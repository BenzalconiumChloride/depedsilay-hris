<?php
include 'modal/add-employee-modal.php';
?>
<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-4">
                <label for="single-select-field" class="form-label">Filter By Name:</label>
                <select class="form-select" id="single-select-field" data-placeholder="Choose one thing">
                    <option></option>
                    <option>Reactive</option>
                    <option>Solution</option>
                    <option>Conglomeration</option>
                    <option>Algoritm</option>
                    <option>Holistic</option>
                </select>
            </div>
            <div class="col-4">
                <label for="single-select-field" class="form-label">Filter By Employee ID:</label>
                <select class="form-select" id="single-select-field" data-placeholder="Choose one thing">
                    <option></option>
                    <option>Reactive</option>
                    <option>Solution</option>
                    <option>Conglomeration</option>
                    <option>Algoritm</option>
                    <option>Holistic</option>
                </select>
            </div>
            <div class="col-4">
                <label for="single-select-field" class="form-label">Filter By Status:</label>
                <select class="form-select" id="single-select-field" data-placeholder="Choose one thing">
                    <option></option>
                    <option>Reactive</option>
                    <option>Solution</option>
                    <option>Conglomeration</option>
                    <option>Algoritm</option>
                    <option>Holistic</option>
                </select>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <button class="btn btn-primary btn-sm mb-3" title="Add Employee" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">Add Employee<i class="fadeIn animated bx bx-plus"></i></button>
            <button class="btn btn-success btn-sm mb-3" title="Export to Excel">Export to Excel<i class="fadeIn animated bx bxs-file-export"></i></button>
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>School / Office</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>EMP001</td>
                        <td>Juan Dela Cruz</td>
                        <td>SDS</td>
                        <td>SDS</td>
                        <td>SDO Silay</td>
                        <td>Active</td>
                        <td>
                            <a class="btn btn-light btn-sm"
                                href="<?= WEB_ROOT; ?>employees/?view=view-employee"
                                title="View Employee">
                                View <i class="fadeIn animated bx bx-show-alt"></i>
                            </a>
                            <a class="btn btn-danger btn-sm " title="Delete Employee">Delete<i class="fadeIn animated bx bx-trash-alt"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="js/locations.js"></script>