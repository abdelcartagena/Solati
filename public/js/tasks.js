const API_URL = 'http://127.0.0.1:8000/api';

const token = localStorage.getItem('token');

if (!token) {
    window.location = '/login';
}

const taskModal =
    new bootstrap.Modal(
        document.getElementById('taskModal')
    );

let table;

$(document).ready(function () {
    const user = JSON.parse(localStorage.getItem('user'));

    $('#welcomeUser').html(
        `Welcome ${user.name}`
    );

    loadTasks();
});


function authHeaders() {

    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };
}


/*
|--------------------------------------------------------------------------
| LOAD TASKS
|--------------------------------------------------------------------------
*/

function loadTasks() {

    fetch(`${API_URL}/tasks`, {
        headers: authHeaders()
    })
    .then(res => res.json())
    .then(response => {

        if ($.fn.DataTable.isDataTable('#tasksTable')) {
            table.destroy();
        }

        table =$('#tasksTable').DataTable({

            data: response.data,
            columns: [
                { data: 'id' },
                { data: 'title' },
                { data: 'description' },
                { data: 'status', render: function (data) {
                    return data === 'completed'
                        ? `<span class="badge bg-success">
                            Completed
                            </span>`

                        : `<span class="badge bg-warning">
                            Pending
                            </span>`;
                    }
                },
                { data: null, render: function (data) {
                    return `
                        <button
                            class="btn btn-primary btn-sm editTask"
                            data-id="${data.id}"
                        >
                            Edit
                        </button>

                        <button
                            class="btn btn-danger btn-sm deleteTask"
                            data-id="${data.id}"
                        >
                            Delete
                        </button>`;
                    }
                }
            ]
        });
    });
}


/*
|--------------------------------------------------------------------------
| OPEN MODAL
|--------------------------------------------------------------------------
*/

$('#btnNewTask').click(
    function () {

    $('#taskForm')[0]
        .reset();

    $('#taskId')
        .val('');

    $('#modalTitle')
        .text('New Task');

    taskModal.show();
});


/*
|--------------------------------------------------------------------------
| SAVE TASK
|--------------------------------------------------------------------------
*/

$('#taskForm').submit(
    function (e) {

    e.preventDefault();

    const id = $('#taskId').val();

    const payload = {
        title: $('#title').val(),
        description: $('#description').val(),
        status: $('#status').val()
    };

    const method =  id ? 'PUT'
        : 'POST';

    const url =  id
        ? `${API_URL}/tasks/${id}`
        : `${API_URL}/tasks`;

    fetch(url, {
        method,
        headers: authHeaders(),
        body: JSON.stringify(payload)
    })
    .then(async res => {

        const result = await res.json();

        if (!res.ok) {
            throw result;
        }

        return result;
    })
    .then(response => {

        Swal.fire({
            icon: 'success',
            title: response.message
        });

        taskModal.hide();

        loadTasks();
    })
    .catch(error => {

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message
        });
    });
});


/*
|--------------------------------------------------------------------------
| EDIT
|--------------------------------------------------------------------------
*/

$(document).on('click','.editTask', function () {

    const id =$(this).data('id');

    fetch(`${API_URL}/tasks/${id}`,{
            headers: authHeaders()
        }
    )
    .then(res => res.json())
    .then(response => {
        $('#taskId').val(response.data.id);
        $('#title').val(response.data.title);
        $('#description').val(response.data.description);
        $('#status').val(response.data.status);

        $('#modalTitle').text('Edit Task');

        taskModal.show();
    });
});


/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

$(document).on('click', '.deleteTask',function () {

    const id = $(this).data('id');

    Swal.fire({
        title: 'Delete task?',
        icon: 'warning',
        showCancelButton: true

    })
    .then(result => {

        if (!result.isConfirmed) {
            return;
        }

        fetch(`${API_URL}/tasks/${id}`, {
                method: 'DELETE',
                headers: authHeaders()
            }
        )
        .then(res =>
            res.json()
        )
        .then(response => {
            Swal.fire({
                icon: 'success',
                title: response.message
            });
            loadTasks();
        });
    });
});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

$('#btnLogout').click( function () {

    fetch(
        `${API_URL}/logout`, {
            method: 'POST',
            headers: authHeaders()
        }
    );

    localStorage.clear();
    window.location = '/login';
});