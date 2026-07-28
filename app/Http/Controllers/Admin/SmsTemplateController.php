<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmsTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SmsTemplateController extends Controller
{
    public function index()
    {
        $templates = SmsTemplate::all(); // Fixed list, no pagination needed
        return view('admin.sms-templates.index', compact('templates'));
    }

    public function edit(SmsTemplate $smsTemplate)
    {
        $availableTags = SmsTemplate::getAvailableTags($smsTemplate->slug);
        return view('admin.sms-templates.edit', compact('smsTemplate', 'availableTags'));
    }

    public function update(Request $request, SmsTemplate $smsTemplate)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $smsTemplate->update($request->only(['content']));

        return redirect()->route('admin.sms-templates.index')->with('success', 'SMS Template updated successfully.');
    }
}
