<?php

require_once __DIR__ . '/../init.php';   // MUST BE FIRST
requireLogin();                          // NOW EXISTS

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/carousel.php';
?>


<?php if (isset($_GET['updated'])): ?>
<div class="alert alert-success text-center">
  Student updated successfully
</div>
<?php endif; ?>





<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hostel Tenancy</title>
  <!--Bootstrap--->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body style="padding: 0; margin:0;">


  <!-- Bootstrap Toast -->
  <!-- Toast -->
  <div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="responseToast" class="toast align-items-center border-0" role="alert" aria-live="assertive"
      aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body" id="toastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>




  <!-- View Student Modal -->
  <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewModalLabel">Student Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <table class="table table-bordered">
            <tbody id="modalBodyContent">
              <!-- Filled dynamically -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>



  <!-- Modal -->
  <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5 text-center" style="color: green" id="exampleModalLabel">Hostel Tenancy</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <!----Form Modal Body---->


          <form id="studentForm" class="row g-3 needs-validation" novalidate enctype="multipart/form-data">


            <div class="col-md-6">
              <label class="form-label">First Name</label>
              <input type="text" id="first_name" name="first_name" class="form-control" placeholder="First name"
                required>
              <div class="invalid-feedback">First name is required</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Last Name</label>
              <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Last name" required>
              <div class="invalid-feedback">First name is required</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="Email address" required>
              <div class="invalid-feedback">Email address is required</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone Number</label>
              <input type="text" id="phone" name="phone" class="form-control" placeholder="Phone Number" required>
            </div>

            <div class="col-12">
              <label class="form-label">Address</label>
              <textarea name="address" id="address" name="address" class="form-control" required></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">University</label>
              <input type="text" id="university" name="university" class="form-control" placeholder="University Name"
                required>
              <div class="invalid-feedback">University name is required</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Study</label>
              <input type="text" id="study" name="study" class="form-control" placeholder="Course of Study" required>
              <div class="invalid-feedback">Course of study is required</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Yearly Rent (€)</label>
              <input type="number" id="yearly_rent" step="0.01" name="yearly_rent" class="form-control"
                placeholder="Yearly Rent" required>
              <div class="invalid-feedback">Yearly rent is required</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Payment Completion</label>
              <select name="payment_completion" id="payment_completion" class="form-select" required>
                <option value="">Select</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Balance (€)</label>
              <input type="number" step="0.01" id="balance" name="balance" class="form-control"
                placeholder="Outstanding Balance (€)" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Payment Date</label>
              <input type="date" name="payment_date" id="payment_date" class="form-control"
                placeholder="Last Payment Date" required>
            </div>


            <div class="col-md-4">
              <label class="form-label">Agreement Completed</label>
              <select name="agreement_completed" id="agreement_completed" class="form-select" required>
                <option value="">Select</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>

            <!-- Image Upload-->

            <div class="col-md-6">
              <label class="form-label">Student Picture</label>
              <input type="file" name="picture" id="picture" class="form-control" accept="image/*" required>


              <!-- Image Preview -->
              <div class="mt-2">
                <img id="imagePreview" src="" alt="Preview" class="img-thumbnail d-none" style="max-height: 150px;">
              </div>
            </div>

            <!-- Submit button -->
            <div class="col-12">
              <button type="submit" class="btn btn-success w-100">Submit</button>
            </div>

          </form>

        </div>
        <div class="modal-footer">
          <button type="button" class=" btn btn-primary">Read Privacy</button>
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>

        </div>
      </div>
    </div>
  </div>

  <div class="container my-2">
    <!----<h1 class="text-center text-success">Student Hostel Tenancy</h1>--->
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-success text-uppercase" data-bs-toggle="modal" data-bs-target="#formModal">
      Add students
    </button>
  </div>


  <div class="container-fluid mt-5">
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Saved Students</h5>
      </div>

      <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>University</th>
              <th>Study</th>
              <th>Yearly Rent (€)</th>
              <th>Payment Completion</th>
              <th>Balance (€)</th>
              <th>Payment Date</th>
              <th>Agreement Completed</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody id="studentsTable">
            <tr>
              <td colspan="9" class="text-center text-muted py-4">
                No students found
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>


  <!------
  AJAX
  FormData
  No recursion
  Clean UX

----->


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
  </script>
  <!--- Jquery, Bootstrap JS and Popper----->

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
  </script>



  <script>
  /****Picture Image Preview */


  $('#studentForm').on('submit', function(e) {
    e.preventDefault();

    const form = this;
    form.classList.add('was-validated');
    if (!form.checkValidity()) return;

    $.ajax({
      url: '../api/student_tenancy.php',
      type: 'POST',
      data: new FormData(form),
      contentType: false,
      processData: false,
      dataType: 'json',

      success: function(res) {
        $('#toastMessage').text(res.message);

        const toast = new bootstrap.Toast(document.getElementById('responseToast'));
        toast.show();

        if (res.status === 'success') {
          form.reset();
          form.classList.remove('was-validated');

          /* SAFE MODAL CLOSE */
          const modalEl = document.getElementById('formModal');
          const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
          modal.hide();

          /* REMOVE BACKDROP & BODY LOCK (IMPORTANT) */
          setTimeout(() => {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css('overflow', '');
          }, 300);

          /* REFRESH TABLE */
          loadStudents();
        }
      },

      error: function() {
        alert('Something went wrong. Check console.');
      }
    });
  });



  /*****Event Listener** */


  document.getElementById('picture').addEventListener('change', function() {
    const file = this.files[0];
    const preview = document.getElementById('imagePreview');

    if (!file) {
      preview.classList.add('d-none');
      preview.src = '';
      return;
    }

    const reader = new FileReader();

    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.classList.remove('d-none');
    };

    reader.readAsDataURL(file);
  });


  /******
   * loadStudents() fetches your data from student_fetch.php.
   * ** */
  function loadStudents() {
    $.get('../api/student_fetch.php', function(data) {
      let rows = '';

      if (!data.length) {
        rows = `
        <tr>
          <td colspan="9" class="text-center text-muted py-4">
            No students found
          </td>
        </tr>`;
      } else {
        data.forEach((s, i) => {
          rows += `
          <tr>
            <td>${i + 1}</td>
            <td>
              ${s.picture
                ? `<img src="../uploads/students/${s.picture}" class="rounded" height="40">`
                : '<span class="text-muted">N/A</span>'}
            </td>
            <td>${s.first_name} ${s.last_name}</td>
            <td>${s.phone}</td>
            <td>${s.email}</td>
            <td>${s.university ?? '-'}</td>
            <td>${s.study}</td>
            <td>${s.yearly_rent}</td>
            <td>${s.payment_completion}</td>
            <td>${s.balance ?? 0}</td>
            <td>${s.payment_date}</td>
            <td>${s.agreement_completed}</td>
            <td>
              <span class="badge bg-${s.agreement_completed === 'Yes' ? 'success' : 'secondary'}">
                ${s.agreement_completed}
              </span>
            </td>
            
            <td>
              <button class="btn btn-sm btn-outline-primary view-btn"
              data-student='${JSON.stringify(s)}'
              data-bs-toggle="modal" data-bs-target="#viewModal"
              >View</button>     
            
            </td>

            <td>
            <a href="../pages/edit_student.php?id=${s.id}" class="btn btn-sm btn-outline-warning ms-1">
               Edit
            </a>

            
            </td>

          </tr>`;
        });
      }

      $('#studentsTable').html(rows);
    });

  }

  // Load on page load

  /* ================================
   INITIAL PAGE LOAD
================================ */
  $(document).ready(function() {
    loadStudents();
  });



  // Add this inside your success block:


  $(document).on('click', '.view-btn', function() {
    const s = $(this).data('student'); // student object
    let modalContent = '';

    // Only include important fields
    const fields = [{
        key: 'picture',
        label: 'Photo'
      },
      {
        key: 'first_name',
        label: 'First Name'
      },
      {
        key: 'last_name',
        label: 'Last Name'
      },

      {
        key: 'phone',
        label: 'Phone'
      },
      {
        key: 'email',
        label: 'Email'
      },
      {
        key: 'university',
        label: 'University'
      },
      {
        key: 'study',
        label: 'Course of Study'
      },
      {
        key: 'yearly_rent',
        label: 'Yearly Rent (€)'
      },
      {
        key: 'payment_completion',
        label: 'Payment Completion'
      },
      {
        key: 'balance',
        label: 'Balance (€)'
      },
      {
        key: 'payment_date',
        label: 'Payment Date'
      },
      {
        key: 'agreement_completed',
        label: 'Agreement Completed'
      }
    ];

    fields.forEach(f => {
      let value = s[f.key] ?? '';

      // Convert 0/1 or Yes/No fields to Yes/No
      if (f.key === 'payment_completion' || f.key === 'agreement_completed') {
        value = value == 1 || value === 'Yes' ? 'Yes' : 'No';
      }

      // Show picture as image
      if (f.key === 'picture' && value) {
        value = `<img src="../uploads/students/${value}" class="img-fluid" style="max-height:100px;">`;
      }

      modalContent += `
  <tr>
    <th>${f.label}</th>
    <td>${value}</td>
  </tr>`;
    });

    $('#modalBodyContent').html(modalContent);
  });
  </script>




</body>

</html>