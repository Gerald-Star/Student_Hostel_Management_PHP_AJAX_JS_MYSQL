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

<body>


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
              <input type="text" id="fname" name="first_name" class="form-control" placeholder="First name" required>
              <div class="invalid-feedback">First name is required</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Last Name</label>
              <input type="text" id="lname" name="last_name" class="form-control" placeholder="Last name" required>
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
              <textarea name="address" id="address" class="form-control" required></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">University Name</label>
              <input type="text" id="university" name="university_name" class="form-control"
                placeholder="University Name" required>
              <div class="invalid-feedback">University name is required</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Course of Study</label>
              <input type="text" id="study" name="course_of_study" class="form-control" placeholder="Course of Study"
                required>
              <div class="invalid-feedback">Course of study is required</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Yearly Rent (€)</label>
              <input type="number" id="rent" step="0.01" name="yearly_rent" class="form-control"
                placeholder="Yearly Rent" required>
              <div class="invalid-feedback">Yearly rent is required</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Completion Payment</label>
              <select name="completion_payment" id="payment" class="form-select" required>
                <option value="">Select</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Outstanding Balance (€)</label>
              <input type="number" step="0.01" id="balance" name="outstanding_balance" class="form-control"
                placeholder="Outstanding Balance (€)" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Last Payment Date</label>
              <input type="date" name="last_payment_date" id="lastpaymentdate" class="form-control"
                placeholder="Last Payment Date" required>
            </div>


            <div class="col-md-4">
              <label class="form-label">Agreement Completed</label>
              <select name="agreementCompleted" id="agreementCompleted" class="form-select" required>
                <option value="">Select</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Student Picture</label>
              <input type="file" name="picture" id="picture" class="form-control" accept="image/*" required>
            </div>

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

  <div class="container my-5">
    <h1 class="text-center text-success">Student Hostel Tenancy</h1>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-success text-uppercase" data-bs-toggle="modal" data-bs-target="#formModal">
      Add students
    </button>


  </div>










  <!--- Jquery, Bootstrap JS and Popper----->

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
  </script>

  <!------
  AJAX
  FormData
  No recursion
  Clean UX

----->

  <script>
  $('#studentForm').on('submit', function(e) {
    e.preventDefault();

    const form = this;
    form.classList.add('was-validated');

    if (!form.checkValidity()) {
      return;
    }

    let formData = new FormData(form);

    $.ajax({
      url: '../api/student_tenancy.php', // ✅ FIXED
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',
      success: function(res) {

        $('#toastMessage').text(res.message);

        let toastEl = document.getElementById('responseToast');
        toastEl.className =
          'toast text-bg-' + (res.status === 'success' ? 'success' : 'danger');

        new bootstrap.Toast(toastEl).show();

        if (res.status === 'success') {
          form.reset();
          form.classList.remove('was-validated');

          // ✅ Bootstrap 5 modal close
          const modalEl = document.getElementById('formModal');
          const modal = bootstrap.Modal.getInstance(modalEl);
          modal.hide();
        }
      }
    });
  });
  </script>








</body>

</html>