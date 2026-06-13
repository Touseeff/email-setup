<?php

namespace App\Http\Controllers\Template;

use App\Http\Controllers\Controller;
use App\Http\Requests\Template\StoreTemplateRequest;
use App\Models\EmailTemplate;
use App\Services\CampaignService;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::orderBy('name')->get();
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(StoreTemplateRequest $request)
    {
        EmailTemplate::create([
            'name' => $request->name,
            'subject_line' => $request->subject_line,
            'body' => $request->body,
            'variables_used' => $this->extractVariables($request->subject_line . ' ' . $request->body),
        ]);

        return redirect()->route('templates.index')->with('success', 'Template created successfully.');
    }

    public function edit(EmailTemplate $template)
    {
        return view('templates.edit', compact('template'));
    }

    public function update(Request $request, EmailTemplate $template)
    {
        $request->validate([
            'subject_line' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $template->update([
            'subject_line' => $request->subject_line,
            'body' => $request->body,
            'variables_used' => $this->extractVariables($request->subject_line . ' ' . $request->body),
        ]);

        return redirect()->route('templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroy(EmailTemplate $template)
    {
        $template->delete();
        return redirect()->route('templates.index')->with('success', 'Template deleted.');
    }

    public function preview(EmailTemplate $template, CampaignService $campaignService)
    {
        $rendered = $campaignService->renderTemplate($template->name, [
            'first_name' => 'John',
            'last_name' => 'Smith',
            'company' => 'Acme Corp',
            'sender_name' => 'Test Sender',
            'sender_email' => 'test@example.com',
        ]);

        return response()->json($rendered);
    }

    private function extractVariables(string $text): array
    {
        preg_match_all('/\{\{\s*(\w+)\s*\}\}/', $text, $matches);
        return array_values(array_unique($matches[1] ?? []));
    }
}
