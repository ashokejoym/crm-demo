 @extends('layouts.app')

@section('content')
<div class="container py-4">
  <h2 class="mb-4">CRM Contacts</h2>

  <!-- Button to open modal -->
  <div class="d-flex justify-content-end mb-3">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#contactModal">+ Add Contact</button>
  </div>

  <!-- Filters -->
  <div class="row mb-3">
    <div class="col-md-3">
      <input type="text" id="filter_name" class="form-control" placeholder="Filter by Name">
    </div>
    <div class="col-md-3">
      <input type="text" id="filter_email" class="form-control" placeholder="Filter by Email">
    </div>
    <div class="col-md-3">
      <select id="filter_gender" class="form-control">
        <option value="">All Genders</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
      </select>
    </div>
    <div class="col-md-3">
      <button id="filterBtn" class="btn btn-secondary">Filter</button>
    </div>
  </div>

  <!-- Contact Table -->
  <table class="table table-bordered" id="contactsTable">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Gender</th>
         <th>Profile Image</th>
          <th>Additional File</th>
              <th>MergeData </th>
        <th>Actions</th>
      </tr>
    </thead>
  <tbody>
@forelse ($contacts as $contact)
  <tr>
    <td>{{ $contact->name }}</td>
    <td>{{ $contact->email }}</td>
    <td>{{ $contact->phone }}</td>
    <td>{{ $contact->gender }}</td>

    {{-- Profile Image --}}
    <td>
      @if ($contact->profile_image)
        <img src="{{ asset('storage/' . $contact->profile_image) }}" alt="Profile" style="max-height: 60px;">
      @else
        N/A
      @endif
    </td>

    {{-- Additional File --}}
    <td>
      @if ($contact->additional_file)
        @php
          $ext = pathinfo($contact->additional_file, PATHINFO_EXTENSION);
          $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        @endphp

        @if ($isImage)
          <img src="{{ asset('storage/' . $contact->additional_file) }}" alt="File" style="max-height: 60px;">
        @else
          <a href="{{ asset('storage/' . $contact->additional_file) }}" target="_blank">
            📎 {{ basename($contact->additional_file) }}
          </a>
        @endif
      @else
        N/A
      @endif
    </td>

    <td>
      @if ($contact->getSecondary)
        {{ $contact->getSecondary->name }}
        {{ $contact->getSecondary->email }}
        {{ $contact->getSecondary->phone }}
      @endif
    </td>

    <td>
      <button class="btn btn-sm btn-info editBtn" data-id="{{ $contact->id }}">Edit</button>
      <button class="btn btn-sm btn-danger deleteBtn" data-id="{{ $contact->id }}">Delete</button>

      @if (empty($contact->getSecondary))
        <button class="btn btn-sm btn-warning mergeBtn" data-id="{{ $contact->id }}">Merge</button>
      @else
        <button class="btn btn-sm btn-success">Merged</button>
      @endif
    </td>
  </tr>
@empty
  <tr>
    <td colspan="8" class="text-center text-muted">No data found</td>
  </tr>
@endforelse
</tbody>


  </table>
</div>

<!-- Contact Modal -->
<div class="modal fade" id="contactModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="max-height: 90vh; overflow: hidden;">
      <form id="contactForm" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="contact_id" name="contact_id">
        <div class="modal-header">
          <h5 class="modal-title">Add Contact</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body" style="overflow-y: auto; max-height: 70vh;">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" required>
              <small id="add_error_name" class="text-danger"></small>

            </div>
            <div class="col-md-6">
              <label class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control">
              <small id="add_error_email" class="text-danger"></small>

            </div>
            <div class="col-md-6">
              <label class="form-label">Phone <span class="text-danger">*</span></label>
              <input type="text" name="phone" class="form-control">
              <small id="add_error_phone" class="text-danger"></small>

            </div>
            <div class="col-md-6">
              <label class="form-label d-block">Gender <span class="text-danger">*</span></label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="male" id="genderMale">
                <label class="form-check-label" for="genderMale">Male</label>
              </div>

              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="female" id="genderFemale">
                <label class="form-check-label" for="genderFemale">Female</label>
              </div>
              
              <small id="add_error_gender" class="text-danger"></small>

            </div>
            
            <div class="col-md-6">
              <label class="form-label">Profile Image <span class="text-danger">*</span></label>
                <input type="file" name="profile_image" class="form-control profile_image_input" id="profile_image_input">
                <img id="profile_image_preview" class="profile_image_preview" src="#" alt="Preview" style="display:none; margin-top:10px; max-height: 100px;">
              <small id="add_error_profile_image" class="text-danger"></small>

            </div>
       
            <div class="col-md-6">
              <label class="form-label">Additional File <span class="text-danger">*</span></label>
              <input type="file" name="additional_file" class="form-control additional_file_input" id="additional_file_input" >
              <small id="additional_file_info" class="d-block mt-2 additional_file_info"></small>
              <small id="add_error_additional_file" class="text-danger"></small>


            </div>
          </div>
@if (count($customFields)> 0)
          <hr class="my-4">


          <h5 class="mb-3">Existing Custom Fields</h5>
          <div class="row g-3" id="customFields">
            @foreach($customFields as $field)
              <div class="col-md-6">
                <label class="form-label">{{ $field->name }}</label>
                <input type="text" class="form-control" name="custom_fields[{{ $field->id }}]">
              </div>
            @endforeach
          </div>
@endif
          <hr class="my-4">

          <h5 class="mb-3" >Add New Custom Field</h5>
          <div id="newCustomFields"></div>
          <button type="button" id="addCustomFieldBtn" class="btn btn-outline-primary btn-sm mb-3">+ Add More Field</button>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Contact</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>





<!-- Merge Modal -->
<div class="modal fade" id="mergeModal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form id="mergeForm" action="{{route('mergeConfirm')}}">
        @csrf
        <input type="hidden" name="master_id" id="master_id">

        <div class="modal-header">
          <h5 class="modal-title">Merge Contacts</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

      <div class="modal-body">
  <label>Select contacts to merge into this one:</label>
  <select name="merge_ids" id="merge_ids" class="form-select"  style="width: 100%">

    
  </select>

</div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" id="MergeButton">Confirm Merge</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Edit Contact Modal -->
<div class="modal fade" id="editContactModal" tabindex="-1" aria-labelledby="editContactModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editContactModalLabel">Edit Contact</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editContactForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <input type="hidden" id="edit_id" name="id">

          <div class="row mb-3">
            <div class="col-md-6">
              <label>Name <span class="text-danger">*</span></label>
              <input type="text" name="name" id="edit_name" class="form-control">
              <small class="text-danger" id="error_name"></small>
            </div>
            <div class="col-md-6">
              <label>Email <span class="text-danger">*</span></label>
              <input type="email" name="email" id="edit_email" class="form-control">
              <small class="text-danger" id="error_email"></small>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label>Phone <span class="text-danger">*</span></label>

              <input type="text" name="phone" id="edit_phone" class="form-control">
              <small class="text-danger" id="error_phone"></small>
            </div>
            <div class="col-md-6">
              <label>Gender <span class="text-danger">*</span></label><br>
              <div>
                <input type="radio" name="gender" value="Male" id="edit_male"> Male
                <input type="radio" name="gender" value="Female" id="edit_female" class="ms-3"> Female
              </div>
              <small class="text-danger" id="error_gender"></small>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label>Profile Image <span class="text-danger">*</span></label>
              <input type="file" name="profile_image" id="edit_profile_image" class="form-control profile_image_input">
              <small class="text-danger" id="error_profile_image"></small>
             
            <img id="profile_image_preview" class="profile_image_preview" src="#" alt="Preview" style="display:none; margin-top:10px; max-height: 100px;">

            </div>

            <div class="col-md-6">
              <label>Additional File <span class="text-danger">*</span></label>
              <input type="file" name="additional_file" id="edit_additional_file" class="form-control additional_file_input">
              <small class="text-danger" id="error_additional_file"></small>
              {{-- <div class="mt-2" id="current_additional_file"></div> --}}
              <small id="additional_file_info" class="d-block mt-2 additional_file_info"></small>


            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="updateBtn">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <div id="loader-overlay">
  <div class="loader"></div>
</div>
</div>

@endsection

@push('scripts')
  


<script>
$(function() {
  

  $('#contactForm').submit(function(e) {


   let names = [];
  let hasDuplicate = false;

   // 1️ Collect all existing custom field names
  $('[name^="custom_fields"]').each(function () {
    let label = $(this).closest('.col-md-6').find('label').text().trim().toLowerCase();
    if (label) names.push(label);
  });

  


  $('[name^="new_fields"][name$="[name]"]').each(function () {
    let newName = $(this).val().trim().toLowerCase();
    if (newName) {
      if (names.includes(newName)) {
        hasDuplicate = true;
      } else {
        names.push(newName);
      }
    }
  });

  if (hasDuplicate) {
    e.preventDefault();
    alert("Duplicate custom field names are not allowed.");
    return false ;
  }

    e.preventDefault();
    let formData = new FormData(this);
    let id = $('#contact_id').val();
    let url = id ? '/contacts/' + id : '/contacts';

    $.ajax({
      url: url,
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: res => {
        alert('Saved successfully!');
        $('#contactForm')[0].reset();
        $('#contact_id').val('');
        $('#contactModal').modal('hide');

         setTimeout(function() {
        window.location.reload();
    }, 1000);
      },
    error: function(xhr) {
      $('#updateBtn').prop('disabled', false).text('Update');
      if (xhr.status == 422) {
        const errors = xhr.responseJSON.errors;
        $('#contactForm small.text-danger').text('');
        $.each(errors, function(field, message) {
          $(`#add_error_${field}`).text(message[0]);
        });
      }
    }
    });

    
  });



  // Open Edit Modal
$(document).on('click', '.editBtn', function () {
    let id = $(this).data('id');

    $.get('/contacts/' + id + '/edit', function (res) {
        let contact = res.contact;

        $('#editContactId').val(contact.id);
        $('#editName').val(contact.name);
        $('#editEmail').val(contact.email);
        $('#editPhone').val(contact.phone);
        $('#editGender').val(contact.gender);

        // Load custom fields
        let fieldsHtml = '';
        res.customFields.forEach(field => {
            let value = '';
            let cfv = contact.custom_field_values.find(v => v.custom_field_id == field.id);
            if (cfv) value = cfv.value;

            fieldsHtml += `
                <div class="form-group">
                    <label>${field.name}</label>
                    <input type="text" name="custom_fields[${field.id}]" value="${value}" class="form-control">
                </div>
            `;
        });
        $('#editCustomFields').html(fieldsHtml);

        $('#editContactModal').modal('show');
    });
});

// Submit Edit Form
$('#editContactForm').submit(function (e) {
    e.preventDefault();

    let id = $('#editContactId').val();
    $.ajax({
        url: '/contacts/' + id,
        method: 'POST',
        data: $(this).serialize(),
        success: function () {
            $('#editContactModal').modal('hide');
            fetchContacts(); // Refresh table
        }
    });
});


 
  $(document).on('click', '.deleteBtn', function () {
    let id = $(this).data('id');

    if (confirm('Are you sure you want to delete this contact?')) {
        $.ajax({
            url: '/contacts/' + id,
            method: 'DELETE',
            data: {
                _token:'{{ csrf_token() }}',
            },
            success: function (res) {
                if (res.success) {
                    alert('Contact deleted successfully.');
                  //  fetchContacts(); // Refresh the contact list

                window.location.reload();
                } else {
                    alert('Something went wrong.');
                }
            },
            error: function () {
                alert('Failed to delete contact.');
            }
        });
    }
});
 
  $('#filterBtn').click(function() {
        $('#loader-overlay').addClass('show');

    $.get('/contacts/filter', {
      name: $('#filter_name').val(),
      email: $('#filter_email').val(),
      gender: $('#filter_gender').val()
    }, function(data) {
      let html = '';
  if (data.length == 0) {
        // Show message when no data found
        html = `<tr>
                  <td colspan="8" class="text-center text-muted">No data found</td>
                </tr>`;
      }
       else {
        // Build each row dynamically
        data.forEach(c => {
          let profileImg = c.profile_image 
              ? `<img src="/storage/${c.profile_image}" alt="Profile" style="max-height: 60px;">`
              : 'N/A';

          let additionalFile = 'N/A';
          if (c.additional_file) {
            const ext = c.additional_file.split('.').pop().toLowerCase();
            const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (imageExts.includes(ext)) {
              additionalFile = `<img src="/storage/${c.additional_file}" alt="File" style="max-height: 60px;">`;
            } else {
              const fileName = c.additional_file.split('/').pop();
              additionalFile = `<a href="/storage/${c.additional_file}" target="_blank">📎 ${fileName}</a>`;
            }
          }

          let mergeData = '';
          if (c.get_secondary) {
            mergeData = `${c.get_secondary.name || ''} ${c.get_secondary.email || ''} ${c.get_secondary.phone || ''}`;
          }

          let mergeButton = '';
          if (!c.get_secondary) {
            mergeButton = `<button class="btn btn-sm btn-warning mergeBtn" data-id="${c.id}">Merge</button>`;
          } else {
            mergeButton = `<button class="btn btn-sm btn-success">Merged</button>`;
          }

          html += `
            <tr>
              <td>${c.name}</td>
              <td>${c.email}</td>
              <td>${c.phone}</td>
              <td>${c.gender}</td>
              <td>${profileImg}</td>
              <td>${additionalFile}</td>
              <td>${mergeData}</td>
              <td>
                <button class="btn btn-sm btn-info editBtn" data-id="${c.id}">Edit</button>
                <button class="btn btn-sm btn-danger deleteBtn" data-id="${c.id}">Delete</button>
                ${mergeButton}
              </td>
            </tr>`;
        });
      }
            $('#contactsTable tbody').html(html);

    }).always(function() {
    // Hide loader once done
      $('#loader-overlay').removeClass('show');
  });
  });

  let fieldCount = 0;
  $('#addCustomFieldBtn').click(function () {
    fieldCount++;
    $('#newCustomFields').append(`
      <div class="row g-2 mb-2 align-items-center">
        <div class="col-md-5">
          <input type="text" name="new_fields[${fieldCount}][name]" class="form-control" placeholder="Field Name" required>
        </div>
        <div class="col-md-5">
          <input type="text" name="new_fields[${fieldCount}][value]" class="form-control" placeholder="Field Value">
        </div>
        <div class="col-md-2 text-end">
          <button type="button" class="btn btn-danger btn-sm removeField">×</button>
        </div>
      </div>
    `);
  });

  $(document).on('click', '.removeField', function () {
    $(this).closest('.row').remove();
  });

});


$('.profile_image_input').on('change', function (e) {
  const file = e.target.files[0];
  if (file && file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = function (e) {
      $('.profile_image_preview').attr('src', e.target.result).show();
    };
    reader.readAsDataURL(file);
  } else {
    $('.profile_image_preview').hide().attr('src', '#');
  }
});



$('.additional_file_input').on('change', function (e) {
  const file = e.target.files[0];
  const info = $('.additional_file_info');

  if (!file) {
    info.html('');
    return;
  }

  const fileURL = URL.createObjectURL(file);

  if (file.type.startsWith('image/')) {
    // Show image
    info.html(`<img src="${fileURL}" alt="Preview" style="max-height:100px;">`);
  } else {
    // Show downloadable link
    info.html(`<a href="${fileURL}" target="_blank">View File</a>`);
  }
});



$(document).on('click', '.mergeBtn', function () {
  const masterId = $(this).data('id');
  $('#master_id').val(masterId);

  $.get(`/contacts/${masterId}/merge-options`, function (contacts) {

    if (Array.isArray(contacts)) {
      let options = '<option value=""></option>';
  if (contacts.length > 0) {

      contacts.forEach(c => {
        options += `<option value="${c.id}">${c.name} (${c.email})</option>`;
      });

      $('#merge_ids').html(options); 
      $('#MergeButton').prop('disabled', false); // Enable submit
      $('#mergeModal').modal('show'); 
    }else{

       $('#merge_ids').html(options); 
      $('#mergeModal').modal('show'); 

          $('#MergeButton').prop('disabled', true); // disable submit

    }
   
    } else {
      console.error('Expected array, got:', contacts);
    }
  });
});



$('#mergeForm').submit(function (e) {
  e.preventDefault();

  const data = {
    master_id: $('#master_id').val(),
    secondary_id: $('#merge_ids').val(),
    _token: $('input[name=_token]').val()
  };

  console.log('Sending:', data); 

  $.ajax({
    url: '{{route('mergeConfirm')}}',
    method: 'POST',
    data: data,
    success: function (res) {
      alert(res.message);
      // Refresh page after alert
    window.location.reload();
    },
    error: function (xhr) {
      console.error('Error:', xhr.responseText);
    }
  });
});




$(document).ready(function () {
  $('#merge_ids').select2({
    dropdownParent: $('#mergeModal'), // important for Bootstrap modals
    placeholder: 'Select contacts',
    width: '100%'
  });
});


</script>


<script>
$(document).on('click', '.editBtn', function() {
  const id = $(this).data('id');

  // Clear previous errors
  $('#editContactForm small.text-danger').text('');

  $.get(`/contacts/${id}/edit`, function(contact) {
    $('#edit_id').val(contact.id);
    $('#edit_name').val(contact.name);
    $('#edit_email').val(contact.email);
    $('#edit_phone').val(contact.phone);

    
    if (contact.gender == 'male') {
      
      $('#edit_male').prop('checked', true);
    } else if (contact.gender == 'female') {
      $('#edit_female').prop('checked', true);
    }

    // Show current profile image
    if (contact.profile_image) {
      // $('.profile_image_preview').html(`<img src="/storage/${contact.profile_image}" style="max-height:60px;">`);
    $('.profile_image_preview').attr('src', `/storage/${contact.profile_image}`).show();
    } else {
      $('.profile_image_preview').html('No image uploaded.');
    }

    // Show current additional file
    if (contact.additional_file) {
      const ext = contact.additional_file.split('.').pop().toLowerCase();
      const imgExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
      if (imgExts.includes(ext)) {
        $('.additional_file_info').html(`<img src="/storage/${contact.additional_file}" style="max-height:60px;">`);
      } else {
        const fileName = contact.additional_file.split('/').pop();
        $('.additional_file_info').html(`<a href="/storage/${contact.additional_file}" target="_blank">📎 ${fileName}</a>`);
      }
    } else {
      $('.additional_file_info').html('No file uploaded.');
    }

    $('#editContactModal').modal('show');
  });
});

// 🔹 Handle Update
$('#editContactForm').submit(function(e) {
  e.preventDefault();
  $('#updateBtn').prop('disabled', true).text('Updating...');

  let formData = new FormData(this);
  const id = $('#edit_id').val();
  formData.append('_method', 'PUT'); // 


  $.ajax({
    url: `/contacts/${id}`,
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    headers: { 'X-HTTP-Method-Override': 'PUT' },
    success: function(res) {
      $('#editContactModal').modal('hide');
      alert('Contact updated successfully!');
      location.reload(); // or call your table reload AJAX
    },
    error: function(xhr) {
      $('#updateBtn').prop('disabled', false).text('Update');
      if (xhr.status === 422) {
        const errors = xhr.responseJSON.errors;
        $('#editContactForm small.text-danger').text('');
        $.each(errors, function(field, message) {
          $(`#error_${field}`).text(message[0]);
        });
      }
    }
  });
});

</script>

@endpush 