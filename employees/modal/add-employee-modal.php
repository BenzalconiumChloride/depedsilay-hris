<div class="modal fade" id="addEmployeeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="addEmployeeModalLabel">Add Employee</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addEmployeeForm">

        <legend class="float-none w-auto p-2">Personal Information</legend>
          <div class="row">
            <div class="col-lg-4 col-md-3 col-sm-12 col-12 mb-3">
              <label for="fullName" class="form-label">Last Name</label>
              <input type="text" class="form-control" id="fullName" name="e_lastName" required>
            </div>

            <div class="col-lg-4 col-md-3 col-sm-12 col-12 mb-3">
              <label for="firstName" class="form-label">First Name</label>
              <input type="text" class="form-control" id="firstName" name="e_firstName" required>
            </div>

            <div class="col-lg-2 col-md-3 col-sm-12 col-12 mb-3">
              <label for="middleName" class="form-label">Middle Name</label>
              <input type="text" class="form-control" id="middleName" name="e_middleName" required>
            </div>

            <div class="col-lg-2 col-md-3 col-sm-12 col-12 mb-3">
              <label for="suffix" class="form-label">Suffix</label>
              <select class="form-control" id="suffix" name="e_suffix">
                <option value="">N/A</option>
                <option value="Jr.">Jr.</option>
                <option value="Sr.">Sr.</option>
                <option value="II">II</option>
                <option value="III">III</option>
                <option value="IV">IV</option>
                <option value="V">V</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="region" class="form-label">Region</label>
              <select id="region" class="form-control" name="e_region">
                <option value="">N/A</option>
              </select>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="province" class="form-label">Province</label>
              <select id="province" class="form-control" name="e_province">
                <option value="">N/A</option>
              </select>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="city" class="form-label">City</label>
              <select id="city" class="form-control" name="e_city">
                <option value="">N/A</option>
              </select>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="barangay" class="form-label">Barangay</label>
              <select id="barangay" class="form-control" name="e_barangay">
                <option value="">N/A</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="umid" class="form-label">UMID <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="umid" name="e_umid" required>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="tin" class="form-label">TIN <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="tin" name="e_tin" required>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="pagibig" class="form-label">PagIbig <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="pagibig" name="e_pagibig" required>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="philhealth" class="form-label">PhilHealth <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="philhealth" name="e_philhealth" required>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="philSys" class="form-label">PhilSys <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="philSys" name="e_philSys" required>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="employeeID" class="form-label">Employee ID <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="employeeID" name="e_empId" required>
            </div>

             <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" id="email" name="e_email" required>
            </div>

             <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
              <label for="contactNumber" class="form-label">Contact Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="contactNumber" name="e_contactNo" required>
            </div>
          </div>
          <label class="text-center text-danger col-12">***Note: Other Information can be added later.***</label>

          <hr>
          <legend class="float-none w-auto p-2">For Service Record</legend>
          <div class="row">
              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label for="designation" class="form-label">Designation/Position<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="designation" name="i_designation" required>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label for="dateHired" class="form-label">Inclusive Dates <i>(From)</i><span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="dateHired" name="i_inclusiveFrom" required>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label for="dateEnd" class="form-label">End Date <i>(To)</i> <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="dateEnd" name="i_inclusiveTo" required>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label for="dateEnd" class="form-label">Status <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="dateEnd" name="i_status" required>
              </div>
          </div>

          <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-3">
              <label for="stationed" class="form-label">Stationed <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="stationed" name="i_stationed" required>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-3">
              <label for="branch" class="form-label">Branch <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="branch" name="i_branch" required>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-3">
              <label for="remarks" class="form-label">Remarks <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="remarks" name="i_remarks" required>
            </div>
          </div>

          <div class="row">
             <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-3">
              <label for="salary" class="form-label">Salary <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="salary" name="i_salary" >
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-3">
              <label for="salaryGrade" class="form-label">Salary Grade <span class="text-danger">*</span></label>
             <select class="form-control" id="salaryGrade" name="i_salaryGrade"></select>
              <script>
                const sel = document.getElementById('salaryGrade');
                for (let i = 1; i <= 33; i++) {
                  const opt = document.createElement('option');
                  opt.value = i;
                  opt.textContent = i;
                  sel.appendChild(opt);
                }
              </script>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-3">
              <label for="stepIncrement" class="form-label">Step Increment <span class="text-danger">*</span></label>
             <select class="form-control" id="stepIncrement" name="i_stepIncrement">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
              </select>
            </div>
          </div>

          <hr>
          <legend>
            Educational Background
            <button type="button" class="btn btn-sm btn-primary float-end" id="addEducationBtn">Add</button>
          </legend>

          <div id="educationContainer">
            <div class="row education-entry">
              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">Educational Level <span class="text-danger">*</span></label>
                <select class="form-control" name="ed_level[]">
                  <option value="Elementary">Elementary</option>
                  <option value="High School">High School</option>
                  <option value="College">College</option>
                  <option value="Bachelor's Degree">Bachelor's Degree</option>
                  <option value="Master's Degree">Master's Degree</option>
                  <option value="Doctorate Degree">Doctorate Degree</option>
                </select>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">School Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="ed_schoolName[]" required>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">Degree <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="ed_degree[]" required>
              </div>

              <div class="col-lg-2 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">Award <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="ed_award[]" required>
              </div>

              <div class="col-lg-1 col-md-12 col-sm-12 col-12 mb-3 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm remove-education-btn">Remove</button>
              </div>
            </div>
          </div>

          <template id="educationTemplate">
            <div class="row education-entry">
              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">Educational Level <span class="text-danger">*</span></label>
                <select class="form-control" name="ed_level[]">
                  <option value="Elementary">Elementary</option>
                  <option value="High School">High School</option>
                  <option value="College">College</option>
                  <option value="Bachelor's Degree">Bachelor's Degree</option>
                  <option value="Master's Degree">Master's Degree</option>
                  <option value="Doctorate Degree">Doctorate Degree</option>
                </select>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">School Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="ed_schoolName[]" required>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">Degree <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="ed_degree[]" required>
              </div>

              <div class="col-lg-2 col-md-6 col-sm-12 col-12 mb-3">
                <label class="form-label">Award <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="ed_award[]" required>
              </div>

              <div class="col-lg-1 col-md-12 col-sm-12 col-12 mb-3 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm remove-education-btn">Remove</button>
              </div>
            </div>
          </template>

          <script>
            (function(){
              const addBtn = document.getElementById('addEducationBtn');
              const container = document.getElementById('educationContainer');
              const template = document.getElementById('educationTemplate').content;

              addBtn.addEventListener('click', () => {
                const clone = document.importNode(template, true);
                container.appendChild(clone);
              });

              container.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-education-btn')) {
                  const entry = e.target.closest('.education-entry');
                  if (entry) entry.remove();
                }
              });
            })();
          </script>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>
