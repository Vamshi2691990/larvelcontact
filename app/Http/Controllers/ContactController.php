<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
        }
        
        $contacts = $query->orderBy('name')->paginate(15);
        
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), Contact::rules());
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Contact::create($request->only(['name', 'phone']));

        return redirect()->route('contacts.index')
            ->with('success', 'Contact created successfully!');
    }

    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validator = Validator::make($request->all(), Contact::rules());
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $contact->update($request->only(['name', 'phone']));

        return redirect()->route('contacts.index')
            ->with('success', 'Contact updated successfully!');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('success', 'Contact deleted successfully!');
    }

    public function bulkImport()
    {
        return view('contacts.bulk-import');
    }

    public function processBulkImport(Request $request)
    {
        $request->validate([
            'xml_file' => 'required|file|mimes:xml|max:2048',
        ]);

        try {
            $xmlContent = file_get_contents($request->file('xml_file')->getRealPath());
            $xml = simplexml_load_string($xmlContent);

            if (!$xml) {
                return redirect()->back()->withErrors(['xml_file' => 'Invalid XML format']);
            }

            $importedCount = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($xml->contact as $contactData) {
                $name = trim((string) $contactData->name);
                $phone = trim((string) $contactData->phone);

                // Validate each contact
                $validator = Validator::make([
                    'name' => $name,
                    'phone' => $phone,
                ], Contact::rules());

                if ($validator->fails()) {
                    $errors[] = "Invalid data for contact: {$name} - " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Check for duplicates (optional - you can modify this logic)
                $existing = Contact::where('phone', $phone)->first();
                if ($existing) {
                    $errors[] = "Duplicate phone number: {$phone} for {$name}";
                    continue;
                }

                Contact::create([
                    'name' => $name,
                    'phone' => $phone,
                ]);

                $importedCount++;
            }

            DB::commit();

            $message = "Successfully imported {$importedCount} contacts.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " contacts had errors.";
            }

            return redirect()->route('contacts.index')
                ->with('success', $message)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['xml_file' => 'Error processing XML file: ' . $e->getMessage()]);
        }
    }
}