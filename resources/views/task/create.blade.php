<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Module</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="p-5">

<div class="container">
    <h2 class="mb-4">Add Single or Multiple Tasks</h2>
    <div id="errorBox" class="alert alert-danger" style="display:none;"></div>
    <div id="successBox" class="alert alert-success" style="display:none;"></div>

    <form id="taskForm">
        @csrf
        
            <div id="taskRepeater">
                <div class="row g-3 mb-3 task-item">
                    <div class="col-md-4">
                        <input type="text" name="title[]" class="form-control" placeholder="Task Title">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="description[]" class="form-control" placeholder="Task Description">
                    </div>
                    <div class="col-md-2 d-flex">
                        <button type="button" class="btn btn-danger removeTask w-100">Remove</button>
                    </div>
                </div>
            </div>

        <button type="button" id="addTask" class="btn btn-success mb-3">+ Add More</button>
        <button type="submit" id="submitBtn" class="btn btn-primary mb-3">Submit Tasks</button>
    </form>

    {{-- Task List Table --}}
    <h2 class="mb-4">Task List</h2>
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>SL NO</th>
                <th>Title</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody id="taskTableBody">
            
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function () {

        // Add new task row
        $("#addTask").click(function () {
            let newRow = `
            <div class="row g-3 mb-3 task-item">
                <div class="col-md-4">
                    <input type="text" name="title[]" class="form-control" placeholder="Task Title">
                </div>
                <div class="col-md-6">
                    <input type="text" name="description[]" class="form-control" placeholder="Task Description">
                </div>
                <div class="col-md-2 d-flex">
                    <button type="button" class="btn btn-danger removeTask w-100">Remove</button>
                </div>
            </div>`;
            $("#taskRepeater").append(newRow);
            toggleSubmitButton();
        });

        // Remove task row
        $(document).on("click", ".removeTask", function () {
            $(this).closest(".task-item").remove();
            toggleSubmitButton();
        });

        //hide and show submit button
        function toggleSubmitButton() {
            if ($(".task-item").length === 0) {
                $("#submitBtn").hide();
            } else {
                $("#submitBtn").show();
            }
        }

        // Submit form with FormData
        $("#taskForm").submit(function (e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ url('store-task') }}", 
                method: "POST",
                data: formData,
                processData: false, 
                contentType: false, 
                success: function(response) {
                    $("#errorBox").hide();
                    $("#successBox").html(response.message).show();
                    $("#taskForm")[0].reset();
                    $("#taskRepeater").html("");

                    // Clear old table rows
                    $("#taskTableBody").html("");

                    // Append new tasks to table
                    response.data.forEach((task, index) => {
                        $("#taskTableBody").append(`
                            <tr>
                                <td>${index + 1}</td>
                                <td>${task.title}</td>
                                <td>${task.description ?? ''}</td>
                            </tr>
                        `);
                    });

                    // Reset form
                    $("#taskForm")[0].reset();
                    $("#taskRepeater").html(`
                        <div class="row g-3 mb-3 task-item">
                            <div class="col-md-4">
                                <input type="text" name="title[]" class="form-control" placeholder="Task Title">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="description[]" class="form-control" placeholder="Task Description">
                            </div>
                            <div class="col-md-2 d-flex">
                                <button type="button" class="btn btn-danger removeTask w-100">Remove</button>
                            </div>
                        </div>
                    `);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = "";
                        $.each(errors, function (key, messages) {
                            errorMessages += messages.join("<br>") + "<br>";
                        });
                        $("#errorBox").html(errorMessages).show();
                    }
                },
            });

        });

    });
</script>
</body>
</html>
