const API_URL = 'http://127.0.0.1:8000/api';

function saveSession(response) {
    localStorage.setItem('token', response.token );
    localStorage.setItem('user', JSON.stringify(response.user));
}

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

$('#loginForm').submit(function (e) {

    e.preventDefault();

    const data = {
        email: $('[name=email]').val(),
        password: $('[name=password]').val()
    };

    fetch(`${API_URL}/login`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(async response => {

        const result = await response.json();
        if (!response.ok) {
            throw result;
        }

        return result;
    })
    .then(response => {

        saveSession(response);

        Swal.fire({
            icon: 'success',
            title: 'Login successful',
            timer: 1200,
            showConfirmButton: false
        });

        setTimeout(() => {
            window.location = '/tasks';
        }, 1000);
    })
    .catch(error => {

        Swal.fire({
            icon: 'error',
            title: error.message || 'Invalid credentials'
        });
    });
});


/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

$('#registerForm').submit(function (e) {

    e.preventDefault();

    const data = {
        name: $('[name=name]').val(),
        email: $('[name=email]').val(),
        password: $('[name=password]').val(),
        password_confirmation: $('[name=password_confirmation]').val()
    };

    fetch(`${API_URL}/register`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(async response => {

        const result = await response.json();

        if (!response.ok) {
            throw result;
        }

        return result;
    })
    .then(response => {

        saveSession(response);

        Swal.fire({
            icon: 'success',
            title: 'Account created!',
            timer: 1200,
            showConfirmButton: false
        });

        setTimeout(() => {
            window.location = '/tasks';
        }, 1000);
    })
    .catch(error => {

        let message = 'Registration error';

        if (error.errors) {
            message =  Object.values(error.errors).flat().join('<br>');
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            html: message
        });
    });
});