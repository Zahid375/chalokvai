#!/usr/bin/env bash
set -euo pipefail

# Create output directory in the app so we can read results from host
mkdir -p /var/www/html/storage/slow_logs

SLOW_LOG="/var/lib/mysql/slow.log"
OUT_SUM="/var/www/html/storage/slow_logs/slow_summary.txt"
OUT_TAIL="/var/www/html/storage/slow_logs/slow_tail.log"

if [ ! -f "$SLOW_LOG" ]; then
  echo "No slow log found at $SLOW_LOG"
  exit 0
fi

# Save tail for quick inspection (last 2000 lines)
tail -n 2000 "$SLOW_LOG" > "$OUT_TAIL" || true

# Aggregate by fingerprint: count and avg Query_time, sample SQL
awk '
BEGIN{RS="\n# Time:"; OFS="\t"}
/Query_time/{
    qt=0; if(match($0,/Query_time: *([0-9.]+)/,m)) qt=m[1];
    sql="";
    n=split($0,lines,"\n");
    for(i=1;i<=n;i++){
        if(lines[i] ~ /^SET timestamp=/){
            for(j=i+1;j<=n;j++){
                if(lines[j] ~ /^#/ || lines[j]=="") break;
                sql = sql lines[j] " ";
            }
            break;
        }
    }
    if(sql==""){
        for(i=n;i>=1;i--){ if(lines[i] !~ /^#/ && lines[i] !~ /^$/) { sql=lines[i]; break } }
    }
    fp=sql;
    gsub(/[0-9]+/, \"?\", fp);
    gsub(/'[^']*'/, \"'?\'\", fp);
    gsub(/\\\"[^\\\"]*\\\"/, '\"?\"', fp);
    count[fp]++; total[fp]+=qt; if(!(fp in sample)) sample[fp]=sql;
}
END{
    for(k in count){
        printf \"%d\\t%.3f\\t%.3f\\t%s\\n\", count[k], total[k]/count[k], total[k], sample[k];
    }
}' "$SLOW_LOG" > "$OUT_SUM"

echo "Summary written to $OUT_SUM (format: count, avg_query_time, total_time, sample_sql)"
echo "Tail written to $OUT_TAIL"


