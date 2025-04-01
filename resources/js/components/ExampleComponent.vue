<template>
    <div class="card">
        <div class="card-header">
            <i class="cil-justify-center"></i> Categories
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary" data-coreui-toggle="modal"
                data-coreui-target="#exampleModal"><span class="cil-plus"></span> New</button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group mb-3">
                        <select class="form-select" id="inputGroupSelect01">
                            <option value="name">Name</option>
                            <option value="description">Description</option>
                        </select>
                        <input type="text" name="" id="" class="form-control" placeholder="Text to search">
                        <button class="btn btn-primary" type="submit"><span class="cil-search"></span> Search</button>
                    </div>
                </div>
            </div>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Options</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-warning" data-coreui-toggle="modal"
                                data-coreui-target="#exampleModal"><span class="cil-pencil"></span></button>
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-danger" data-coreui-toggle="modal"
                                data-coreui-target="#deleteModal"><span class="cil-trash"></span></button>
                        </td>
                        <td>Equipment</td>
                        <td>Electronic devices</td>
                        <td><span class="badge text-bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td>
                            <button type="button" class="btn btn-warning" data-coreui-toggle="modal"
                                data-coreui-target="#exampleModal"><span class="cil-pencil"></span></button>
                            <button type="button" class="btn btn-danger" data-coreui-toggle="modal"
                                data-coreui-target="#deleteModal"><span class="cil-trash"></span></button>
                        </td>
                        <td>Equipment</td>
                        <td>Electronic devices</td>
                        <td><span class="badge text-bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td>
                            <button type="button" class="btn btn-warning" data-coreui-toggle="modal"
                                data-coreui-target="#exampleModal"><span class="cil-pencil"></span></button>
                            <button type="button" class="btn btn-danger" data-coreui-toggle="modal"
                                data-coreui-target="#deleteModal"><span class="cil-trash"></span></button>
                        </td>
                        <td>Equipment</td>
                        <td>Electronic devices</td>
                        <td><span class="badge text-bg-secondary">Inactive</span></td>
                    </tr>
                    <tr>
                        <td>
                            <button type="button" class="btn btn-warning" data-coreui-toggle="modal"
                                data-coreui-target="#exampleModal"><span class="cil-pencil"></span></button>
                            <button type="button" class="btn btn-danger" data-coreui-toggle="modal"
                                data-coreui-target="#deleteModal"><span class="cil-trash"></span></button>
                        </td>
                        <td>Equipment</td>
                        <td>Electronic devices</td>
                        <td><span class="badge text-bg-secondary">Inactive</span></td>
                    </tr>
                    <tr>
                        <td>
                            <button type="button" class="btn btn-warning" data-coreui-toggle="modal"
                                data-coreui-target="#exampleModal"><span class="cil-pencil"></span></button>
                            <button type="button" class="btn btn-danger" data-coreui-toggle="modal"
                                data-coreui-target="#deleteModal"><span class="cil-trash"></span></button>
                        </td>
                        <td>Equipment</td>
                        <td>Electronic devices</td>
                        <td><span class="badge text-bg-success">Active</span></td>
                    </tr>
                </tbody>
            </table>
            <nav aria-label="...">
                <ul class="pagination">
                    <li class="page-item disabled">
                        <a class="page-link">Previous</a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item active" aria-current="page">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add category</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        <div class="row mb-3">
                            <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputName"
                                    aria-describedby="passwordHelpInline">
                                <span id="passwordHelpInline" class="form-text">
                                    (*) Enter the name of the category
                                </span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputDescription" class="col-sm-2 col-form-label">Description</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputDescription">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Delete Category</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete the category?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    mounted() {
        console.log('Component mounted.')
    }
}
</script>