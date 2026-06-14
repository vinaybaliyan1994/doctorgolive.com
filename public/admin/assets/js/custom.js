$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // LOGIN FORM
    $(".actionForm").on("submit", function (event) {
        var thisForm = $(this);

        // Check form validity using HTML5 checkValidity() method
        if (!thisForm[0].checkValidity()) {
            event.preventDefault(); // Prevent form submission if invalid
            event.stopPropagation(); // Stop event propagation
            thisForm.addClass('was-validated'); // Add Bootstrap validation classes
            triggerAlert('Input fields are required', 'error'); // Display validation message
        } else {
            // Form is valid, allow default form submission
            // No need for AJAX here as per your requirement
            // alert("Form submitted successfully!"); // Example alert (replace with actual form submission logic)
        }
    });



    // actionAjaxForm
    $(".actionAjaxForm").on("submit", function (event) {

        var $this = $(this).parent();
        event.preventDefault();
        var thisForm = $(this);
        checkFormValidation(event, thisForm);

        $.ajax({
            method: "post",
            url: $(this).prop("action"),
            data: new FormData(this),
            dataType: "JSON",
            contentType: false,
            cache: false,
            processData: false,
            success: function (response) {
                if (response.status == true) {
                    triggerAlert(response.message, "success");

                } else {
                    triggerAlert(response.message, "error");
                }
            },
        });
    });

    //change update
    $(document).on("change", ".update", function () {
        var data_id = $(this).data("id");
        var data_url = $(this).data("url");
        var data_column = $(this).data("column");
        var data_value = $(this).val();
        update_data(data_id, data_column, data_value, data_url);
    });



    // udae data
    function update_data(data_id, data_column, data_value, data_url) {
        //alert(id+data_column+value);
        // if lead type change status lead <=> potential

        $.ajax({
            url: data_url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                data_id: data_id,
                data_column: data_column,
                data_value: data_value,
            },
            success: function (response) {
                if (response.status == true) {
                    triggerAlert(response.message, "success");
                } else {
                    triggerAlert(response.message, "error");
                }
            },
        });
    }


    // Delete Menu Item
    $("body").on("click", ".dataDelete", function (e) {
        e.preventDefault();
        var $button = $(this);
        var data_url = $button.data("url");

        swal({
            title: "Are you sure?",
            text: "This post will be delete!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, move it!"
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    method: "DELETE",
                    url: data_url,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.status === true) {
                            // Animate the parent <tr> element
                            $button.parents("tr")
                                .animate(
                                    {
                                        backgroundColor: "#003"
                                    },
                                    "slow"
                                )
                                .animate(
                                    {
                                        opacity: "hide"
                                    },
                                    "slow",
                                    function () {
                                        $(this).remove(); // Remove the row after animations
                                        // Update DataTables or UI if needed
                                    }
                                );
                            swal({
                                title: "Moved!",
                                text: response.message,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            swal({
                                title: "Error!",
                                text: response.message,
                                icon: "error",
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function (xhr) {
                        console.log('Soft Delete Error:', xhr.responseText);
                        swal({
                            title: "Error!",
                            text: "Failed to move post to recycle bin. Please try again.",
                            icon: "error",
                            timer: 3000,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });
    });

    // $("body").on("click", ".dataDelete", function () {
    //     var data_url = $(this).data("url");
    //     swal({
    //         title: "Are you sure?",
    //         text: "Once deleted, you will not be able to recover this imaginary file!",
    //         icon: "warning",
    //         buttons: true,
    //         dangerMode: true,
    //     }).then((willDelete) => {
    //         if (willDelete) {
    //             $.ajax({
    //                 method: "DELETE",
    //                 url: data_url,
    //                 success: function (response) {
    //                     if (response.status == true) {
    //                         triggerAlert(response.message, "success");
    //                     } else {
    //                         triggerAlert(response.message, "error");
    //                     }
    //                 },
    //             });
    //             $(this)
    //                 .parents("tr")
    //                 .animate(
    //                     {
    //                         backgroundColor: "#003",
    //                     },
    //                     "slow"
    //                 )
    //                 .animate(
    //                     {
    //                         opacity: "hide",
    //                     },
    //                     "slow"
    //                 );
    //             setInterval(function () {
    //                 $("#altMESSAGE").html("");
    //             }, 5000);
    //         } else {
    //             swal("Your imaginary file is safe!");
    //         }
    //     });
    // });

    // change status
    $(document).on("change", ".changStatus", function (e) {
        e.preventDefault();

        var mode = $(this).prop("checked");
        var id = $(this).val();
        var data_id = $(this).data("id");
        var data_url = $(this).data("url");
        var data_column = $(this).data("column");

        $.ajax({
            url: data_url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                mode: mode,
                id: data_id,
                data_column: data_column
            },
            success: function (response) {
                if (response.status == true) {
                    triggerAlert(response.message, "success");
                } else {
                    triggerAlert(response.message, "error");
                }
            },
            error: function (xhr, status, error) {
                // Handle AJAX errors here if needed
                console.error("AJAX Error:", status, error);
                triggerAlert("An error occurred while processing your request.", "error");
            }
        });
    });

});

// function checkFormValidation(event, thisForm) {
//     if (thisForm[0].checkValidity() === false) {
//         event.preventDefault();
//         event.stopPropagation();
//     } else {
//         // Replace alert with ajax submit here...
//         alert("your form is valid and ready to send");
//     }
//     // Add bootstrap 4 was-validated classes to trigger validation messages
//     thisForm.addClass("was-validated");
//     triggerAlert('All fields are required', "error");
// }

function checkFormValidation(event, thisForm) {
    // Check if the form is valid
    if (thisForm[0].checkValidity() === false) {
        event.preventDefault(); // Prevent form submission
        event.stopPropagation(); // Stop event propagation

        // Add Bootstrap 4 'was-validated' class to trigger validation styles
        thisForm.addClass('was-validated');

        // Show an alert or custom message indicating validation error
        triggerAlert('Input fields are required', 'error');
    } else {
        // If form is valid, proceed with form submission
        // alert("Your form is valid and ready to send");
    }
}




