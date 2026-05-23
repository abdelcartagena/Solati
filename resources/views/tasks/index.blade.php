@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-body">

        <div class="d-flex
                    justify-content-between
                    align-items-center
                    mb-4">

            <div>

                <h2 class="mb-0">
                    Task Manager
                </h2>

                <small class="text-muted"
                       id="welcomeUser">
                </small>

            </div>

            <div>

                <button
                    class="btn btn-success"
                    id="btnNewTask"
                >
                    + New Task
                </button>

                <button
                    class="btn btn-danger"
                    id="btnLogout"
                >
                    Logout
                </button>

            </div>
        </div>

        <table
            id="tasksTable"
            class="table table-striped"
        >
            <thead>

            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th width="180">
                    Actions
                </th>
            </tr>

            </thead>
        </table>

    </div>
</div>


<!-- Modal -->

<div
    class="modal fade"
    id="taskModal"
    tabindex="-1"
>

    <div class="modal-dialog">

        <div class="modal-content">

            <form id="taskForm">

                <div class="modal-header">

                    <h5 id="modalTitle">
                        New Task
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body">

                    <input
                        type="hidden"
                        id="taskId"
                    >

                    <div class="mb-3">

                        <label>
                            Title
                        </label>

                        <input
                            type="text"
                            id="title"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="mb-3">

                        <label>
                            Description
                        </label>

                        <textarea
                            id="description"
                            class="form-control"
                        ></textarea>

                    </div>

                    <div class="mb-3">

                        <label>
                            Status
                        </label>

                        <select
                            id="status"
                            class="form-control"
                        >
                            <option
                                value="pending"
                            >
                                Pending
                            </option>

                            <option
                                value="completed"
                            >
                                Completed
                            </option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Save
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="/js/tasks.js"></script>
@endsection