<?php
// The dashboard: the student table, the modals, and the JavaScript behind them.
// db.php is loaded for the department, gender and semester lists.
require 'db.php';

// Builds the <option> tags for a dropdown. Used by the Add row and the Edit form.
function option_list($items)
{
    $html = '<option value="">Choose...</option>';
    foreach ($items as $item) {
        $html .= '<option>' . htmlspecialchars($item) . '</option>';
    }
    return $html;
}
$yesterday = date('Y-m-d', strtotime('yesterday'));   // the latest allowed date of birth
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System</title>

    <!-- Bootstrap 5, then the DataTables styles made for Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.1.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs5@3.0.3/css/responsive.bootstrap5.min.css">
</head>
<body class="bg-body-tertiary">

<nav class="navbar bg-primary shadow-sm" data-bs-theme="dark">
    <div class="container-xxl">
        <span class="navbar-brand mb-0 fw-semibold">Student Management System</span>
        <a class="btn btn-outline-light btn-sm" href="logout.php">Log out</a>
    </div>
</nav>

<!-- Success and error alerts appear here, above any open modal -->
<div id="alerts" class="position-fixed top-0 end-0 p-3" style="z-index: 1100; max-width: 26rem" aria-live="polite"></div>

<main class="container-xxl py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-body-secondary mb-0">Add, view, edit and delete student records.</p>
        </div>
        <div class="card border-0 border-start border-primary border-4 shadow-sm">
            <div class="card-body py-2 px-4">
                <div class="text-body-secondary small">Total Students</div>
                <div id="totalStudents" class="fs-3 fw-bold lh-sm">0</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-body d-flex justify-content-between align-items-center py-3">
            <h2 class="h5 mb-0">Student Records</h2>
            <button type="button" id="addButton" class="btn btn-primary">Add Student</button>
        </div>
        <div class="card-body">
            <!-- The rows are loaded from the database by DataTables -->
            <table id="studentsTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Father Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Department</th>
                        <th>Semester</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>

            <!-- The Add row. JavaScript puts it at the top of the table, hidden until "Add Student"
                 is clicked. form="addForm" links each input to the empty form below. -->
            <template id="addRowTemplate">
                <tbody id="addRow" class="d-none">
                    <tr class="table-primary align-top">
                        <td><input class="form-control form-control-sm" style="width: 3.25rem" value="Auto" aria-label="Student ID, created automatically" disabled></td>
                        <td class="photo-field position-relative">
                            <input type="file" class="btn-check photo-file" id="add_photo" form="addForm" accept="image/*">
                            <label class="btn btn-outline-primary btn-sm text-nowrap" for="add_photo">+ Photo</label>
                            <label class="d-none" for="add_photo" role="button"><img class="photo-preview rounded-circle" width="32" height="32" alt="Chosen photo. Click to change it."></label>
                            <input type="hidden" form="addForm" name="photo">
                            <div class="invalid-feedback"></div>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" style="min-width: 6.5rem" form="addForm" name="full_name" aria-label="Full Name" maxlength="100" required>
                            <div class="invalid-feedback"></div>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" style="min-width: 6.5rem" form="addForm" name="father_name" aria-label="Father Name" maxlength="100" required>
                            <div class="invalid-feedback"></div>
                        </td>
                        <td>
                            <input type="email" class="form-control form-control-sm" style="min-width: 10rem" form="addForm" name="email" aria-label="Email Address" maxlength="150" required>
                            <div class="invalid-feedback"></div>
                        </td>
                        <td>
                            <input type="tel" class="form-control form-control-sm" style="min-width: 7rem" form="addForm" name="phone" aria-label="Phone Number" maxlength="20" required>
                            <div class="invalid-feedback text-wrap"></div>
                        </td>
                        <td>
                            <select class="form-select form-select-sm" style="min-width: 6rem" form="addForm" name="gender" aria-label="Gender" required><?= option_list(GENDERS) ?></select>
                            <div class="invalid-feedback"></div>
                        </td>
                        <td>
                            <input type="date" class="form-control form-control-sm" style="min-width: 8.5rem" form="addForm" name="date_of_birth" aria-label="Date of Birth"
                                   min="1900-01-01" max="<?= $yesterday ?>" required>
                            <div class="invalid-feedback text-wrap"></div>
                        </td>
                        <td>
                            <select class="form-select form-select-sm" style="min-width: 7.75rem" form="addForm" name="department" aria-label="Department" required><?= option_list(DEPARTMENTS) ?></select>
                            <div class="invalid-feedback"></div>
                        </td>
                        <td>
                            <select class="form-select form-select-sm" style="min-width: 6rem" form="addForm" name="semester" aria-label="Semester" required><?= option_list(range(1, MAX_SEMESTER)) ?></select>
                            <div class="invalid-feedback"></div>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" style="min-width: 8rem" form="addForm" name="address" aria-label="Address" maxlength="255" required>
                            <div class="invalid-feedback"></div>
                        </td>
                        <td class="text-nowrap">
                            <button type="submit" form="addForm" class="btn btn-success btn-sm">Save</button>
                            <button type="button" id="cancelAdd" class="btn btn-outline-secondary btn-sm">Cancel</button>
                        </td>
                    </tr>
                </tbody>
            </template>
            <form id="addForm" novalidate></form>
        </div>
    </div>
</main>

<!-- Edit modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-fullscreen-sm-down modal-dialog-scrollable">
        <!-- novalidate: the messages are shown by JavaScript in Bootstrap style -->
        <form id="editForm" class="modal-content" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="editTitle">Edit Student</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="student_id">Student ID</label>
                        <input type="text" class="form-control" id="student_id" name="student_id" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="full_name">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" maxlength="100" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="father_name">Father Name</label>
                        <input type="text" class="form-control" id="father_name" name="father_name" maxlength="100" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="150" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" maxlength="20" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="gender">Gender</label>
                        <select class="form-select" id="gender" name="gender" required><?= option_list(GENDERS) ?></select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="date_of_birth">Date of Birth</label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                               min="1900-01-01" max="<?= $yesterday ?>" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="department">Department</label>
                        <select class="form-select" id="department" name="department" required><?= option_list(DEPARTMENTS) ?></select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="semester">Semester</label>
                        <select class="form-select" id="semester" name="semester" required><?= option_list(range(1, MAX_SEMESTER)) ?></select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_photo">Photo (optional)</label>
                        <div class="photo-field d-flex gap-2">
                            <img class="photo-preview rounded-circle flex-shrink-0" width="38" height="38" alt="Current photo">
                            <div class="flex-grow-1">
                                <input type="file" class="form-control photo-file" id="edit_photo" accept="image/*">
                                <input type="hidden" name="photo">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2" maxlength="255" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- View modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="viewTitle">Student Details</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="viewPhoto" class="rounded-circle d-block mx-auto mb-3" width="120" height="120" alt="Student photo">
                <dl class="row mb-0" id="viewDetails"></dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="deleteTitle">Delete Student</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Delete <strong id="deleteName" class="text-break"></strong>? This cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDelete" class="btn btn-danger">Delete Student</button>
            </div>
        </div>
    </div>
</div>

<!-- The order matters: jQuery, Bootstrap, DataTables, then the DataTables add-ons -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive@3.0.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs5@3.0.3/js/responsive.bootstrap5.min.js"></script>

<script>
$(function () {
    const editModal = new bootstrap.Modal('#editModal');
    const viewModal = new bootstrap.Modal('#viewModal');
    const deleteModal = new bootstrap.Modal('#deleteModal');
    const addForm = $('#addForm');
    const editForm = $('#editForm');
    let deleteId = null;   // the student waiting for delete confirmation

    // ---------- Alerts ----------

    function showAlert(type, message) {
        const alert = $('<div class="alert alert-dismissible fade show shadow" role="alert">')
            .addClass('alert-' + type)
            .text(message)   // .text() keeps any HTML in the message harmless
            .append('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>');
        $('#alerts').empty().append(alert);
        if (type === 'success') {
            setTimeout(function () { alert.remove(); }, 5000);
        }
    }

    // Runs when a request fails. Shows the server's message if it sent one.
    function showRequestError(xhr) {
        if (xhr.status === 401) {   // the login has expired
            window.location.href = 'login.php';
            return;
        }
        const answer = xhr.responseJSON;
        showAlert('danger', answer && answer.message ? answer.message : 'Could not reach the server. Please try again.');
    }

    // ---------- Photos ----------

    // Draws a simple dummy picture for a student without a photo. The colours depend on the ID,
    // so each student keeps the same picture.
    function dummyPhoto(student) {
        const id = Number(student.student_id);
        const pick = function (list, step) { return list[Math.floor(id / step) % list.length]; };
        const background = pick(['#cfe2ff', '#d1e7dd', '#fff3cd', '#f8d7da', '#e2d9f3'], 1);
        const shirt = pick(['#0d6efd', '#198754', '#fd7e14', '#6f42c1', '#20c997', '#d63384', '#495057'], 1);
        const skin = pick(['#f1c9a5', '#e0ac7e', '#c68642', '#a86b3c'], 1);
        const hair = pick(['#2b1d14', '#1c1c1c', '#4a2c17'], 1);
        const longHair = student.gender === 'Female' || (student.gender === 'Other' && id % 2 === 0);
        const svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80">' +
            '<rect width="80" height="80" fill="' + background + '"/>' +
            (longHair ? '<path d="M21 36C21 10 59 10 59 36V60H21Z" fill="' + hair + '"/>' : '') +
            '<path d="M12 80C12 62 26 58 40 58S68 62 68 80Z" fill="' + shirt + '"/>' +
            '<path d="M34 46H46V58C46 64 34 64 34 58Z" fill="' + skin + '"/>' +
            '<ellipse cx="40" cy="37" rx="14" ry="16" fill="' + skin + '"/>' +
            (longHair
                ? '<path d="M25 38C24 16 56 16 55 38C53 30 46 27 38 25C35 30 28 31 25 38Z" fill="' + hair + '"/>'
                : '<path d="M25 35C22 14 58 14 55 35C53 29 50 27 40 27S27 29 25 35Z" fill="' + hair + '"/>') +
            '<circle cx="34.5" cy="38" r="1.6" fill="#222"/><circle cx="45.5" cy="38" r="1.6" fill="#222"/>' +
            '<path d="M35 45Q40 49 45 45" stroke="#222" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>';
        return 'data:image/svg+xml,' + encodeURIComponent(svg);
    }

    // The address of the student's own photo, or a dummy picture if there is none.
    function photoAddress(student) {
        return student.photo
            ? 'photo.php?student_id=' + student.student_id + '&v=' + student.photo
            : dummyPhoto(student);
    }

    // Cuts the middle square out of a picture and makes it 200 x 200, so it is small enough for the database.
    function shrinkPhoto(image) {
        const canvas = document.createElement('canvas');
        canvas.width = canvas.height = 200;
        const context = canvas.getContext('2d');
        const side = Math.min(image.naturalWidth, image.naturalHeight);
        context.fillStyle = '#fff';   // behind transparent pictures
        context.fillRect(0, 0, 200, 200);
        context.drawImage(image, (image.naturalWidth - side) / 2, (image.naturalHeight - side) / 2, side, side, 0, 0, 200, 200);
        return canvas.toDataURL('image/jpeg', 0.8);
    }

    // Runs when a photo is chosen in the Add row or the Edit form.
    $(document).on('change', '.photo-file', function () {
        const input = this;
        const field = $(input).closest('.photo-field');
        const hidden = field.find('[name=photo]').val('').removeClass('is-invalid');
        if (!input.files.length) {
            return;
        }
        const image = new Image();
        image.onload = function () {
            const photo = shrinkPhoto(image);
            URL.revokeObjectURL(image.src);
            hidden.val(photo.split(',')[1]);   // only the base64 part
            field.find('.photo-preview').attr('src', photo);
            // In the Add row, the chosen photo replaces the "+ Photo" button.
            field.children('label.btn').addClass('d-none').next('label').removeClass('d-none');
        };
        image.onerror = function () {
            URL.revokeObjectURL(image.src);
            input.value = '';
            showFieldError(input, 'Choose a JPG or PNG picture.');
        };
        image.src = URL.createObjectURL(input.files[0]);
    });

    // ---------- DataTable (READ) ----------

    // Show loading errors as a Bootstrap alert, not as a browser popup.
    $.fn.dataTable.ext.errMode = 'none';

    // Escapes HTML, so text typed by a user can never run as code.
    const safeText = $.fn.dataTable.render.text();

    const table = $('#studentsTable').DataTable({
        ajax: { url: 'fetch_students.php', error: showRequestError },
        responsive: true,        // columns that do not fit move under the row's arrow
        order: [[0, 'desc']],    // newest student first
        lengthMenu: [5, 10, 25, 50, 100],
        pageLength: 10,
        language: { emptyTable: 'No students yet. Click "Add Student" to create the first record.' },
        // responsivePriority: the lowest numbers stay visible longest on small screens
        columns: [
            { data: 'student_id', responsivePriority: 3 },
            {
                data: null,
                orderable: false,
                searchable: false,
                responsivePriority: 4,
                render: function (data, type, student) {
                    return '<img class="rounded-circle" width="40" height="40" alt="" src="' + photoAddress(student) + '">';
                }
            },
            { data: 'full_name', render: safeText, responsivePriority: 1 },
            { data: 'father_name', render: safeText, responsivePriority: 8 },
            { data: 'email', render: safeText, responsivePriority: 6 },
            { data: 'phone', render: safeText, className: 'text-nowrap', responsivePriority: 7 },
            { data: 'gender', render: safeText, responsivePriority: 9 },
            { data: 'date_of_birth', className: 'text-nowrap', responsivePriority: 10 },
            { data: 'department', render: safeText, responsivePriority: 4 },
            { data: 'semester', responsivePriority: 5 },
            { data: 'address', render: safeText, responsivePriority: 11 },
            {
                data: 'student_id',
                orderable: false,
                searchable: false,
                responsivePriority: 2,
                className: 'text-nowrap',
                render: function (id) {
                    return '<div class="btn-group btn-group-sm">' +
                        '<button type="button" class="btn btn-outline-primary view-button" data-id="' + id + '">View</button>' +
                        '<button type="button" class="btn btn-outline-success edit-button" data-id="' + id + '">Edit</button>' +
                        '<button type="button" class="btn btn-outline-danger delete-button" data-id="' + id + '">Delete</button>' +
                        '</div>';
                }
            }
        ]
    });

    // Runs after every load, so the counter always matches the database.
    table.on('xhr', function (event, settings, json) {
        if (json) {
            $('#totalStudents').text(json.data.length);
        }
    });

    // Loads one student, then passes it to the function that opens the modal.
    function loadStudent(button, openModal) {
        button.prop('disabled', true);
        $.getJSON('get_student.php', { student_id: button.data('id') })
            .done(function (answer) { openModal(answer.student); })
            .fail(showRequestError)
            .always(function () { button.prop('disabled', false); });
    }

    // ---------- Form helpers (used by Add and Edit) ----------

    function showFieldError(field, message) {
        $(field).addClass('is-invalid').siblings('.invalid-feedback').text(message);
    }

    // form[0].elements also finds the inputs of the Add row, which are outside the form tag.
    function resetForm(form) {
        form[0].reset();
        $(form[0].elements).removeClass('is-invalid');
        // reset() does not clear hidden inputs or bring back the "+ Photo" button.
        $(form[0].elements.photo).val('')
            .siblings('label').addClass('d-none').filter('.btn').removeClass('d-none');
    }

    $(document).on('input change', '.is-invalid', function () {
        $(this).removeClass('is-invalid');
    });

    // Checks the form and sends it to the PHP file. Calls whenSaved if it worked.
    function saveForm(form, url, whenSaved) {
        const fields = $(form[0].elements);
        const saveButton = fields.filter('[type=submit]');
        fields.removeClass('is-invalid');

        // First check in the browser, using the rules written in the HTML.
        fields.filter('[required]').each(function () {
            if (!this.checkValidity()) {
                showFieldError(this, this.validationMessage);
            }
        });
        if (fields.filter('.is-invalid').length) {
            fields.filter('.is-invalid').first().trigger('focus');
            return;
        }

        saveButton.prop('disabled', true);   // prevents saving twice
        $.post(url, form.serialize(), null, 'json')
            .done(function (answer) {
                showAlert('success', answer.message);
                whenSaved();
            })
            .fail(function (xhr) {
                // The server checks everything again and names the wrong fields.
                $.each(xhr.responseJSON && xhr.responseJSON.errors || {}, function (name, message) {
                    showFieldError(form[0].elements[name], message);
                });
                fields.filter('.is-invalid').first().trigger('focus');
                showRequestError(xhr);
            })
            .always(function () { saveButton.prop('disabled', false); });
    }

    // ---------- CREATE: a new row inside the table ----------

    // Added after DataTables has started, so DataTables does not treat it as a student.
    $('#studentsTable thead').after($('#addRowTemplate').prop('content'));

    // If the row is wider than the screen, the table scrolls sideways.
    $('#studentsTable').parent().addClass('table-responsive');

    function showAddRow(show) {
        resetForm(addForm);
        $('#addRow').toggleClass('d-none', !show);
        // While adding, use the full page width and smaller text, so the row fits most screens.
        $('nav > div, main').toggleClass('container-xxl', !show).toggleClass('container-fluid', show);
        $('#studentsTable').toggleClass('table-sm small', show);
        // The class "all" tells DataTables to show every column, so each input has its heading.
        $(table.columns().header()).toggleClass('all', show);
        table.responsive.rebuild();
        table.responsive.recalc();
        if (show) {
            addForm[0].elements.full_name.focus({ preventScroll: true });
        }
    }

    $('#addButton').on('click', function () {
        if ($('#addRow').hasClass('d-none')) {
            showAddRow(true);
        } else {
            addForm[0].elements.full_name.focus();   // already open: keep what was typed
        }
    });

    $('#cancelAdd').on('click', function () { showAddRow(false); });

    addForm.on('submit', function (event) {
        event.preventDefault();   // no page reload
        saveForm(addForm, 'add_student.php', function () {
            showAddRow(false);
            table.ajax.reload();
        });
    });

    // ---------- UPDATE ----------

    $('#studentsTable').on('click', '.edit-button', function () {
        loadStudent($(this), function (student) {
            resetForm(editForm);
            // The database column names and the input names are the same.
            $.each(student, function (name, value) {
                if (name !== 'photo') {
                    $(editForm[0].elements[name]).val(value);
                }
            });
            editForm.find('.photo-preview').attr('src', photoAddress(student));
            editModal.show();
        });
    });

    editForm.on('submit', function (event) {
        event.preventDefault();
        saveForm(editForm, 'update_student.php', function () {
            editModal.hide();
            table.ajax.reload(null, false);   // stay on the same page of the table
        });
    });

    // ---------- VIEW ----------

    const labels = {
        student_id: 'Student ID',
        full_name: 'Full Name',
        father_name: 'Father Name',
        email: 'Email Address',
        phone: 'Phone Number',
        gender: 'Gender',
        date_of_birth: 'Date of Birth',
        department: 'Department',
        semester: 'Semester',
        address: 'Address'
    };

    $('#studentsTable').on('click', '.view-button', function () {
        loadStudent($(this), function (student) {
            $('#viewPhoto').attr('src', photoAddress(student));
            $('#viewDetails').empty();
            $.each(labels, function (name, label) {
                $('#viewDetails').append(
                    $('<dt class="col-sm-4 text-body-secondary fw-normal">').text(label),
                    $('<dd class="col-sm-8 fw-medium text-break">').text(student[name])
                );
            });
            viewModal.show();
        });
    });

    // ---------- DELETE ----------

    $('#studentsTable').on('click', '.delete-button', function () {
        loadStudent($(this), function (student) {
            deleteId = student.student_id;
            $('#deleteName').text(student.full_name + ' (ID ' + student.student_id + ')');
            deleteModal.show();
        });
    });

    $('#confirmDelete').on('click', function () {
        const button = $(this).prop('disabled', true);
        $.post('delete_student.php', { student_id: deleteId }, null, 'json')
            .done(function (answer) { showAlert('success', answer.message); })
            .fail(showRequestError)
            .always(function () {
                button.prop('disabled', false);
                deleteModal.hide();
                table.ajax.reload(function () {
                    // If that was the last row on this page, go back to the last page that has rows.
                    const info = table.page.info();
                    if (info.page > 0 && info.page >= info.pages) {
                        table.page('last').draw('page');
                    }
                }, false);
            });
    });
});
</script>
</body>
</html>
