<?php

namespace App\Http\Controllers\Contact;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contact\ImportContactsRequest;
use App\Models\Contact;
use App\Models\SendLog;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        $contacts = $query->orderBy('created_at', 'desc')->paginate(25)->withQueryString();

        $stats = [
            'total' => Contact::count(),
            'active' => Contact::active()->count(),
            'opted_out' => Contact::optedOut()->count(),
            'bounced' => Contact::bounced()->count(),
        ];

        return view('contacts.index', compact('contacts', 'stats'));
    }

    public function show(Contact $contact)
    {
        $sendHistory = SendLog::with('campaign')
            ->where('contact_id', $contact->id)
            ->orderBy('sent_at', 'desc')
            ->get();

        return view('contacts.show', compact('contact', 'sendHistory'));
    }

    public function import()
    {
        return view('contacts.import');
    }

    public function processImport(ImportContactsRequest $request, ContactService $contactService)
    {
        $result = $contactService->importFromUpload($request->file('csv_file'));

        return redirect()->route('contacts.index')
            ->with('success', "Imported {$result['imported']} contacts. Skipped {$result['skipped']}.")
            ->with('import_errors', $result['errors']);
    }

    public function optOut(Contact $contact)
    {
        $contact->update(['status' => 'opted_out']);
        return response()->json(['status' => 'opted_out']);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact deleted.');
    }

    public function export()
    {
        $contacts = Contact::all();

        $callback = function () use ($contacts) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['email', 'first_name', 'last_name', 'company', 'status']);
            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->email,
                    $contact->first_name,
                    $contact->last_name,
                    $contact->company,
                    $contact->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contacts_' . date('Y-m-d') . '.csv"',
        ]);
    }
}
