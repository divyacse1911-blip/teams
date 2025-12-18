// jQuery Validation for all forms
document.addEventListener('DOMContentLoaded', function() {
    // Load jQuery and jQuery Validation from CDN or make sure they're available
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }

    // User Create/Edit Form Validation
    $('form#userForm').each(function() {
        $(this).validate({
            rules: {
                name: {
                    required: true,
                    maxlength: 255,
                    minlength: 2
                },
                email: {
                    required: true,
                    email: true,
                    maxlength: 255
                },
                password: {
                    required: function() {
                        return $(this.form).attr('data-form-type') === 'create';
                    },
                    minlength: 8,
                    maxlength: 255
                },
                role: {
                    required: true,
                    digits: true,
                    range: [1, 3]
                },
                status: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: "Name is required",
                    maxlength: "Name cannot exceed 255 characters",
                    minlength: "Name must be at least 2 characters"
                },
                email: {
                    required: "Email is required",
                    email: "Please enter a valid email address",
                    maxlength: "Email cannot exceed 255 characters"
                },
                password: {
                    required: "Password is required",
                    minlength: "Password must be at least 8 characters",
                    maxlength: "Password cannot exceed 255 characters"
                },
                role: {
                    required: "Role is required",
                    digits: "Role must be a number (1, 2, or 3)",
                    range: "Role must be 1 (Admin), 2 (Manager), or 3 (Team Member)"
                },
                status: {
                    required: "Status is required"
                }
            },
            errorClass: "text-red-600 text-sm",
            errorElement: "div",
            highlight: function(element) {
                $(element).addClass('border-red-500').removeClass('border-gray-300');
            },
            unhighlight: function(element) {
                $(element).removeClass('border-red-500').addClass('border-gray-300');
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            }
        });
    });

    // Login Form Validation
    $('form#loginForm').each(function() {
        $(this).validate({
            rules: {
                email: {
                    required: true,
                    email: true,
                    maxlength: 255
                },
                password: {
                    required: true
                }
            },
            messages: {
                email: {
                    required: "Email is required",
                    email: "Please enter a valid email address",
                    maxlength: "Email cannot exceed 255 characters"
                },
                password: {
                    required: "Password is required"
                }
            },
            errorClass: "text-red-600 text-sm",
            errorElement: "div",
            highlight: function(element) {
                $(element).addClass('border-red-500').removeClass('border-gray-300');
            },
            unhighlight: function(element) {
                $(element).removeClass('border-red-500').addClass('border-gray-300');
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            }
        });
    });

    // Meeting Form Validation
    $('form#meetingForm').each(function() {
        $(this).validate({
            rules: {
                meeting_date: {
                    required: true,
                    date: true
                },
                meeting_type: {
                    required: true
                },
                notes: {
                    maxlength: 5000
                }
            },
            messages: {
                meeting_date: {
                    required: "Meeting date is required",
                    date: "Please enter a valid date"
                },
                meeting_type: {
                    required: "Meeting type is required"
                },
                notes: {
                    maxlength: "Notes cannot exceed 5000 characters"
                }
            },
            errorClass: "text-red-600 text-sm",
            errorElement: "div",
            highlight: function(element) {
                $(element).addClass('border-red-500').removeClass('border-gray-300');
            },
            unhighlight: function(element) {
                $(element).removeClass('border-red-500').addClass('border-gray-300');
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            }
        });
    });

    // Action Item Form Validation
    $('form#actionItemForm').each(function() {
        $(this).validate({
            rules: {
                meeting_id: {
                    required: true
                },
                description: {
                    required: true,
                    minlength: 10,
                    maxlength: 1000
                },
                owner_id: {
                    required: true
                },
                due_date: {
                    required: true,
                    date: true
                },
                status: {
                    required: true
                },
                related_user_id: {
                    digits: true
                }
            },
            messages: {
                meeting_id: {
                    required: "Please select a meeting"
                },
                description: {
                    required: "Description is required",
                    minlength: "Description must be at least 10 characters",
                    maxlength: "Description cannot exceed 1000 characters"
                },
                owner_id: {
                    required: "Please select an owner"
                },
                due_date: {
                    required: "Due date is required",
                    date: "Please enter a valid date"
                },
                status: {
                    required: "Status is required"
                },
                related_user_id: {
                    digits: "Invalid user selected"
                }
            },
            errorClass: "text-red-600 text-sm",
            errorElement: "div",
            highlight: function(element) {
                $(element).addClass('border-red-500').removeClass('border-gray-300');
            },
            unhighlight: function(element) {
                $(element).removeClass('border-red-500').addClass('border-gray-300');
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            }
        });
    });

    // Member Review Form Validation
    $('form#memberReviewForm').each(function() {
        $(this).validate({
            rules: {
                meeting_id: {
                    required: true
                },
                user_id: {
                    required: true
                },
                current_focus: {
                    maxlength: 2000
                },
                client_issues: {
                    maxlength: 2000
                },
                team_issues: {
                    maxlength: 2000
                },
                assigned_focus: {
                    maxlength: 1000
                },
                learning_plan: {
                    maxlength: 2000
                },
                learning_deadline: {
                    date: true
                },
                tool_suggestions: {
                    maxlength: 1000
                }
            },
            messages: {
                meeting_id: {
                    required: "Please select a meeting"
                },
                user_id: {
                    required: "Please select a team member"
                },
                current_focus: {
                    maxlength: "Current focus cannot exceed 2000 characters"
                },
                client_issues: {
                    maxlength: "Client issues cannot exceed 2000 characters"
                },
                team_issues: {
                    maxlength: "Team issues cannot exceed 2000 characters"
                },
                assigned_focus: {
                    maxlength: "Assigned focus cannot exceed 1000 characters"
                },
                learning_plan: {
                    maxlength: "Learning plan cannot exceed 2000 characters"
                },
                learning_deadline: {
                    date: "Please enter a valid date"
                },
                tool_suggestions: {
                    maxlength: "Tool suggestions cannot exceed 1000 characters"
                }
            },
            errorClass: "text-red-600 text-sm",
            errorElement: "div",
            highlight: function(element) {
                $(element).addClass('border-red-500').removeClass('border-gray-300');
            },
            unhighlight: function(element) {
                $(element).removeClass('border-red-500').addClass('border-gray-300');
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            }
        });
    });

});
