<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactCustomFieldValue;
use App\Models\CustomField;
use App\Models\User;
use Illuminate\Http\Request;

class ContactController extends Controller
{
  public function index()
  {

    return view('contacts.index', [
      'contacts' => Contact::where('is_merged', false)
        ->with('customFieldValues.customField')
        ->get(),
      'customFields' => CustomField::all()
    ]);
  }

  public function store(Request $request)
  {

      $request->validate([
      'name' => 'required',
      'gender' => 'required',
      'email' => 'required|email|unique:contacts,email',
      'phone' => 'required|unique:contacts,phone',
      'profile_image' => 'nullable|image|max:2048',
      'additional_file' => 'nullable|file|max:2048',
  ]);


    $data = $request->only(['name', 'email', 'phone', 'gender']);

    // Handle file uploads
    if ($request->hasFile('profile_image')) {
      $data['profile_image'] = $request->file('profile_image')->store('uploads', 'public');
    }

    if ($request->hasFile('additional_file')) {
      $data['additional_file'] = $request->file('additional_file')->store('uploads', 'public');
    }
    $contact = Contact::create($data);


    foreach ($request->input('new_fields', []) as $newField) {
      $fieldName = trim($newField['name'] ?? '');

      if (!empty($fieldName)) {
        // Check if a field with the same name already exists
        $existing = CustomField::where('name', $fieldName)->first();

        if ($existing) {
          // Optional: Skip or return error
          return back()->with('error', "Field '{$fieldName}' already exists and cannot be duplicated.");
        }

        // Proceed to create the field
        $customField = CustomField::create([
          'name' => $fieldName,
          'type' => 'text',
        ]);

        ContactCustomFieldValue::create([
          'contact_id' => $contact->id,
          'custom_field_id' => $customField->id,
          'value' => $newField['value'] ?? '',
        ]);
      }
    }



    return response()->json(['success' => true, 'contact' =>  $contact->load('customFieldValues.customField')]);
  }


  public function destroy($id)
  {

    $contact = Contact::findOrFail($id);

    // Delete related custom field values
    $contact->customFieldValues()->delete();
    $contact->getSecondary()->delete();
    //Deleted 

    if (Contact::count() <= 1) {

      CustomField::query()->delete(); // Truncate 
    }

    // Delete the contact itself
    $contact->delete();

    return response()->json(['success' => true]);
  }

  public function filter(Request $r)
  {
    $q = Contact::query()->where('is_merged', false);
    if ($r->name)  $q->where('name', 'like', "%{$r->name}%");
    if ($r->email) $q->where('email', 'like', "%{$r->email}%");
    if ($r->gender) $q->where('gender', $r->gender);
    return response()->json($q->with('customFieldValues.customField')->get());
  }


  public function mergeConfirm(Request $r)
  {

    
    $masterData = Contact::find($r->master_id);
    $SecondaryData = Contact::find($r->secondary_id);

    if ($SecondaryData->email != $masterData->email && $SecondaryData->phone != $masterData->phone) {


      $SecondaryData->is_merged = true;
      $SecondaryData->merged_into_id = $masterData->id;
      $SecondaryData->save();
      return response()->json(['success'=>true,'message'=>'Merge Successfully']);

    }


    // $SecondaryData->is_merged = true;
    // $SecondaryData->merged_into_id = $masterData->id;
    // $SecondaryData->save();

    // return response()->json(['success'=>true,'master'=>$m->load('customFieldValues.customField')]);
  }





  public function mergeOptions($id)
  {
    $contacts = Contact::where('id', '!=', $id)
      ->where('is_merged', '')->whereDoesntHave('getSecondary')
      ->get(['id', 'name', 'email']);

    return response()->json($contacts);
  }


  public function edit($id)
  {
    $contact = Contact::findOrFail($id);
    return response()->json($contact);
  }

  public function update(Request $request, $id)
  {

    $validated = $request->validate([
    'name' => 'required',
    'gender' => 'required',
    'email' => 'required|email|unique:contacts,email,' . $id,
    'phone' => 'required|unique:contacts,phone,' . $id,
    'profile_image' => 'nullable|image|max:2048',
    'additional_file' => 'nullable|file|max:2048',
]);
    $contact = Contact::findOrFail($id);
    $contact->name = $validated['name'];
    $contact->email = $validated['email'];
    $contact->phone = $validated['phone'];
    $contact->gender = $validated['gender'];

    if ($request->hasFile('profile_image')) {
      $path = $request->file('profile_image')->store('contacts', 'public');
      $contact->profile_image = $path;
    }

    if ($request->hasFile('additional_file')) {
      $path = $request->file('additional_file')->store('contacts', 'public');
      $contact->additional_file = $path;
    }

    $contact->save();

    return response()->json(['success' => true]);
  }
}
