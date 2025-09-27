$('.navbar').hide();
$(window).on('load', (function () {
   
    $('#loginButton').on('click', function (e) {
        e.preventDefault();
        loginData();
    });

    $('#employeeListBtn').on('click', function (e) {
        fetchEmployeeList();
    });
    
    $('#ChangePassButton').on('click', function (e) {
         e.preventDefault();
        showChangePassword();
    });
}));
$(document).on('click', '.edit-user', function(e) {
    e.preventDefault();

    InfoEmp($(this).data('id'));

});

function validation() 
{

        let firmcode = $('#firmcode').val().trim();
            let username = $('#username').val().trim();
            let password = $('#password').val().trim();

        if (!firmcode || !username || !password) {
            alert("Please fill all fields!");
            return true;
        }
        return false; 
        var failed = false;
        return failed;
}

function loginData() {
    if (validation()) {
        return;
    }

        let data = {
                firmcode: $('#firmcode').val(),
                username: $('#username').val(),
                password: $('#password').val()
            };

            $.ajax({
                url: 'login.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function (response) {
                    console.log('Login response:', response);

                    if (response.error) {
                        alert(response.error);
                        return;
                    }

                    if (response.datatable && Array.isArray(response.datatable)) {
                    
                        $('.navbar').show();
                        $('#loginModal').modal('hide');
                        $('#login1').hide();
                    } else {
                        alert("Login successful, but unexpected response format.");
                        
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    // This runs if login.php returns a 401 Unauthorized status
                    console.error("AJAX error details:", jqXHR.responseText, textStatus, errorThrown);
                    alert("Error on login: " + textStatus + " - " + errorThrown);
                    
                    // FIX: Ensure navbar remains hidden on failure
                    $('.navbar').hide();
                }
                });
}


function fetchEmployeeList() {
    $.ajax({
        url: 'employeelist.php',
        method: 'GET',
        dataType: 'json',
        success: function (empResponse) {
            console.log('Employee list response:', empResponse);

            if (empResponse.error) {
                alert(empResponse.error);
                return;
            }

            if ($.fn.DataTable.isDataTable('#empTable')) {
                // If the table exists, destroy it before adding new data
                $('#empTable').DataTable().destroy(); 
            }
            $('#empTable').empty(); // Clear existing table data

             let table = $('#empTable').DataTable({
                data: [],
                columns: [
                    { data: 'firmid', title: 'Firm ID' },
                    { data: 'firm_code', title: 'Firm Code' },
                    { data: 'firm_name', title: 'Firm Name' },
                    { data: 'userID', title: 'User ID' },
                    { data: 'username', title: 'Username' },
                    { data: 'email', title: 'Email' },
                    { data: 'role', title: 'Role' },
                    { data: 'inactive', title: 'Inactive' },
                    // { data: 'downloadrights', title: 'Download Rights' },
                    // { data: 'deleterights', title: 'Delete Rights' },
                    // employee.js (inside fetchEmployeeList function)
                    { 
                    data: null,
                    title: "Action",
                    render: function (data, type, row) {
                        return `
                            <div class="d-flex justify-content-center"> 
                                <button class="btn btn-sm me-1 btn-warning reset-password" data-id="${row.userID}" id="resetPasswordBtn">
                                    <i class="fa fa-key"></i>
                                </button>
                                <button class="btn btn-sm me-1 btn-primary edit-user" data-bs-toggle="modal" data-bs-target="#UpdateEmployee" data-id="${row.userID}" id="editUserBtn">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <button class="btn btn-sm me-1 btn-danger delete-user" data-id="${row.userID}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>`;
                        }
                    }
                    ],
                    "dom": '<"d-flex justify-content-between"lf>' + 
                        'tr' + 
                        '<"d-flex justify-content-between"ip>'
                });

            if (empResponse.data && Array.isArray(empResponse.data)) {
                table.clear();
                table.rows.add(empResponse.data); 
                table.draw();

                $('#tableContainer').show();
                $('#login1').hide();
                $('#loginModal').modal('hide');
                
            } else {
                alert("Unexpected response format from employee list.");
            }
             $('.reset-password').on('click', function() {
                const targetId = $(this).data('id'); 
                $('#targetUserId').val(targetId);     
                $('#changePassword').val('');
                $('#rPassword').val('');            
                $('#resPassword').modal('show');
        
            });
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error("AJAX error details:", jqXHR.responseText, textStatus, errorThrown);
            alert("Error loading employee list: " + textStatus + " - " + errorThrown);
        }
    });
}

function showChangePassword(){

    const targetId = $('#targetUserId').val(); 
    console.log("Target User ID being sent:", targetId); 
    const newPassword = $('#changePassword').val();
    const confirmPassword = $('#rPassword').val();
    
    if (newPassword !== confirmPassword) {
        alert('Passwords do not match.');

        return;
    }
    if (newPassword.length < 6) {
        alert('Password must be at least 6 characters long.');
        return;
    }

    $.ajax({
        url: 'employeechangepassword.php',
        type: 'POST',
        data: {
            targetUserId: targetId, 
            changePassword: newPassword, 
            rPassword: confirmPassword   
        },
        dataType: 'json',
        success: function (response) {
            console.log('Change password response:', response);
            // var result = $.parseJSON(response);
            if (response.error) {
                alert(response.error);
                 $('#resPassword').modal('hide'); 
                return;
            }
            if (response.success) {
                alert(response.message); 
                $('#resPassword').modal('hide'); 
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error("AJAX error details:", jqXHR.responseText, textStatus, errorThrown);
            alert("Error on change password: " + textStatus + " - " + errorThrown);
        }
    });
}
function InfoEmp(id){

    $('#userId').val(id); 
    
    $.ajax({
        type:'POST',
        url:'employeeinfo.php',
        dataType:'json',
        data:{userId: id}, // Key is 'userId' to match the PHP file
        success : function(response){
            console.log('User Info Response:', response);

            if (response.success && response.data) {
                const data = response.data;
                //names must match with html and php file
                $('#name').val(data.name);
                $('#email').val(data.email);
                $('#mobile').val(data.mobile);
                $('#admin').val(data.Admin);
                $('#downloadrights').val(data.Downloadrights);
                $('#deleterights').val(data.Deleterights);
                $('#inactive').val(data.Inactive); 
                $('#UpdateEmployee').modal('show');
            } else {
                alert(response.error || 'Failed to retrieve user data.');
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error, xhr.responseText);
            alert("Error fetching user details. Check console for details.");
        }
    });
}