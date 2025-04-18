<template>
    <div class="card">
        <div class="card-header">
            <i class="cil-justify-center"></i> Purchases
            <!-- Button trigger modal -->
            <button @click="openModal('purchase', 'register')" type="button" class="btn btn-primary"><span
                    class="cil-plus"></span> New</button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group mb-3">
                        <select class="form-select" v-model="criteria">
                            <option value="receipt_type">Receipt Type</option>
                            <option value="receipt_number">Receipt Number</option>
                            <option value="datetime">Datetime</option>
                        </select>
                        <input type="text" v-model="search" @keyup.enter="listPurchase(1, search, criteria)"
                            class="form-control" placeholder="Text to search">
                        <button class="btn btn-primary" type="submit" @click="listPurchase(1, search, criteria)"><span
                                class="cil-search"></span> Search</button>
                    </div>
                </div>
            </div>
            <div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Options</th>
                            <th>User</th>
                            <th>Supplier</th>
                            <th>Receipt type</th>
                            <th>Receipt Series</th>
                            <th>Receipt Number</th>
                            <th>Datetime</th>
                            <th>Total</th>
                            <th>Tax</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="purchase in purchaseArray" :key="purchase.id">
                            <td>
                                <!-- Button trigger modal -->
                                <button @click="openModal('purchase', 'update', purchase)" type="button"
                                    class="btn btn-success"><span class="cil-eye"></span></button> &nbsp;
                                <template v-if="purchase.status == 'Registered'">
                                    <button type="button" class="btn btn-danger"
                                        @click="deactivatePurchase(purchase.id)"><span class="cil-trash"></span></button>
                                </template>                                
                            </td>
                            <td v-text="purchase.user"></td>
                            <td v-text="purchase.name"></td>
                            <td v-text="purchase.receipt_type"></td>
                            <td v-text="purchase.receipt_series"></td>
                            <td v-text="purchase.receipt_number"></td>
                            <td v-text="purchase.datetime"></td>
                            <td v-text="purchase.total"></td>
                            <td v-text="purchase.tax"></td>
                            <td v-text="purchase.status"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav aria-label="...">
                <ul class="pagination">
                    <li class="page-item" v-if="pagination.current_page > 1">
                        <a class="page-link" href="#"
                            @click.prevent="changePage(pagination.current_page - 1, search, criteria)">Previous</a>
                    </li>
                    <li class="page-item" aria-current="page" v-for="page in pagesNumber" :key="page"
                        :class="[page == isActived ? 'active' : '']"><a class="page-link" href="#"
                            @click.prevent="changePage(page, search, criteria)" v-text="page"></a></li>
                    <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                        <a class="page-link" href="#"
                            @click.prevent="changePage(pagination.current_page + 1, search, criteria)">Next</a>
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
                    <h5 class="modal-title" id="exampleModalLabel" v-text="modalTitle"></h5>
                    <button type="button" class="btn-close" @click="closeModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        <div class="row mb-3">
                            <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" v-model="name">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputDocumentType" class="col-sm-2 col-form-label">Document Type</label>
                            <div class="col-sm-10">
                                <select class="form-select" aria-label="Default select example" v-model="document_type">
                                    <option value="DNI">DNI</option>
                                    <option value="RUC">RUC</option>
                                    <option value="PASS">PASS</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputNumber" class="col-sm-2 col-form-label">Number</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputNumber" v-model="document_number">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputAddress" class="col-sm-2 col-form-label">Address</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputAddress" v-model="address">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputPhone" class="col-sm-2 col-form-label">Phone</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputPhone" v-model="phone">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10">
                                <input type="email" class="form-control" id="inputEmail" v-model="email">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputUser" class="col-sm-2 col-form-label">Role (*)</label>
                            <div class="col-sm-10">
                                <select class="form-select" aria-label="Default select example" v-model="role_id">
                                    <option selected value="0">Select a role</option>
                                    <option v-for="role in roleArray" :key="role.id" :value="role.id"
                                        v-text="role.name">
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputUser" class="col-sm-2 col-form-label">User (*)</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputUser" v-model="user">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputPassword" class="col-sm-2 col-form-label">Password (*)</label>
                            <div class="col-sm-10">
                                <input type="password" class="form-control" id="inputPassword" v-model="password">
                            </div>
                        </div>
                        <div v-show="personError" class="row-mb-3">
                            <div class="text-center">
                                <div v-for="error in errorDisplayMessagePerson" :key="error" v-text="error"
                                    class="text-danger">

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="closeModal()">Close</button>
                    <button type="button" class="btn btn-primary" v-if="actionType == 1" @click="registerPerson()">Save
                        changes</button>
                    <button type="button" class="btn btn-primary" v-if="actionType == 2"
                        @click="updatePerson()">Update</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Swal from 'sweetalert2';

export default {
    data() {
        return {
            purchase_id: 0,
            supplier_id: 0,
            name: '',
            receipt_type: 'Ticket',
            receipt_series: '',
            receipt_number: '',
            tax: 0.18,
            total: 0.0,
            purchaseArray: [],
            detailArray: [],

            myModal: null,
            modalTitle: '',
            actionType: 0,
            purchaseError: 0,
            errorDisplayMessagePurchase: [],
            pagination: {
                'current_page': 0,
                'from': 0,
                'last_page': 0,
                'per_page': 0,
                'to': 0,
                'total': 0,
            },
            offset: 3,
            criteria: 'receipt_number',
            search: '',
        }
    },
    computed: {
        isActived: function () {
            return this.pagination.current_page;
        },

        // Calculate the pagination elements
        pagesNumber: function () {
            if (!this.pagination.to) {
                return [];
            }

            let from = this.pagination.current_page - this.offset;

            if (from < 1) {
                from = 1;
            }

            let to = from + (this.offset * 2);

            if (to >= this.pagination.last_page) {
                to = this.pagination.last_page;
            }

            let pagesArray = [];

            while (from <= to) {
                pagesArray.push(from);
                from++;
            }

            return pagesArray;
        }
    },
    methods: {
        listPurchase(page, search, criteria) {
            let me = this;
            let url = '/purchase?page=' + page + '&search=' + search + '&criteria=' + criteria;

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success
                    response = response.data;
                    me.purchaseArray = response.purchases.data;
                    me.pagination = response.pagination;
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                });
        },
        selectRole() {
            let me = this;
            let url = '/role/selectRole';

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success                    
                    response = response.data;
                    me.roleArray = response.roles;
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                });
        },
        changePage(page, search, criteria) {
            let me = this;

            // Refresh the current page.
            me.pagination.current_page = page;

            // Send the request to view the data of that page.
            me.listPurchase(page, search, criteria);
        },
        registerPerson() {
            if (this.validatePerson()) {
                return;
            }

            let me = this;

            axios.post('/user/store', {
                'name': this.name,
                'document_type': this.document_type,
                'document_number': this.document_number,
                'address': this.address,
                'phone': this.phone,
                'email': this.email,
                'user': this.user,
                'password': this.password,
                'role_id': this.role_id,
            }).then(function (response) {
                me.closeModal();
                me.listPerson(1, '', 'name');
            }).catch(function (error) {
                console.log(error);
            });
        },
        updatePerson() {
            if (this.validatePerson()) {
                return;
            }

            let me = this;

            axios.put('/user/update', {
                'name': this.name,
                'document_type': this.document_type,
                'document_number': this.document_number,
                'address': this.address,
                'phone': this.phone,
                'email': this.email,
                'user': this.user,
                'password': this.password,
                'role_id': this.role_id,
                'id': this.person_id
            }).then(function (response) {
                me.closeModal();
                me.listPerson(1, '', 'name');
            }).catch(function (error) {
                console.log(error);
            });
        },
        validatePerson() {
            this.personError = 0;
            this.errorDisplayMessagePerson = [];

            if (!this.name) {
                this.errorDisplayMessagePerson.push('The person\'s name cannot be empty.');
            }

            if (!this.user) {
                this.errorDisplayMessagePerson.push('The username cannot be empty.');
            }

            if (!this.password) {
                this.errorDisplayMessagePerson.push('The password cannot be empty.');
            }

            if (this.role_id == 0) {
                this.errorDisplayMessagePerson.push('You must select a role for the user.');
            }

            if (this.errorDisplayMessagePerson.length) {
                this.personError = 1;
            }

            return this.personError;
        },
        closeModal() {
            this.myModal.hide();
            this.modalTitle = '';
            this.name = '';
            this.document_type = 'DNI';
            this.document_number = '';
            this.address = '';
            this.phone = '';
            this.email = '';
            this.user = '';
            this.password = '';
            this.role_id = 0;
            this.personError = 0;
        },
        openModal(model, action, data = []) {
            this.selectRole();
            switch (model) {
                case 'person':
                    switch (action) {
                        case 'register':
                            this.myModal.show();
                            this.modalTitle = 'Register User';
                            this.name = '';
                            this.document_type = 'DNI';
                            this.document_number = '';
                            this.address = '';
                            this.phone = '';
                            this.email = '';
                            this.user = '';
                            this.password = '';
                            this.role_id = 0;
                            this.actionType = 1;
                            break;

                        case 'update':
                            // console.log(data);
                            this.myModal.show();
                            this.modalTitle = 'Update User';
                            this.actionType = 2;
                            this.person_id = data['id'];
                            this.name = data['name'];
                            this.document_type = data['document_type'];
                            this.document_number = data['document_number'];
                            this.address = data['address'];
                            this.phone = data['phone'];
                            this.email = data['email'];
                            this.user = data['user'];
                            this.password = data['password'];
                            this.role_id = data['role_id'];
                            break;

                        default:
                            break;
                    }
                    break;

                default:
                    break;
            }
        },
        deactivateUser(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
                title: "Are you sure you want to deactivate this user?",
                text: "You will be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, deactivate it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    let me = this;

                    axios.put('/user/destroy', {
                        'id': id
                    }).then(function (response) {
                        me.listPerson(1, '', 'name');
                        swalWithBootstrapButtons.fire({
                            title: "Deactivated!",
                            text: "The user has been deactivated.",
                            icon: "success"
                        });
                    }).catch(function (error) {
                        console.log(error);
                    });

                } else if (
                    /* Read more about handling dismissals below */
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    // swalWithBootstrapButtons.fire({
                    //     title: "Cancelled",
                    //     text: "Your imaginary file is safe :)",
                    //     icon: "error"
                    // });
                }
            });
        },
        activateUser(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
                title: "Are you sure you want to activate this user?",
                text: "You will be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, activate it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    let me = this;

                    axios.put('/user/restore', {
                        'id': id
                    }).then(function (response) {
                        me.listPerson(1, '', 'name');
                        swalWithBootstrapButtons.fire({
                            title: "Activated!",
                            text: "The user has been activated.",
                            icon: "success"
                        });
                    }).catch(function (error) {
                        console.log(error);
                    });

                } else if (
                    /* Read more about handling dismissals below */
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    // swalWithBootstrapButtons.fire({
                    //     title: "Cancelled",
                    //     text: "Your imaginary file is safe :)",
                    //     icon: "error"
                    // });
                }
            });
        },
    },
    mounted() {
        this.listPurchase(1, this.search, this.criteria);
        this.myModal = new coreui.Modal(document.getElementById("exampleModal"));
    }
}
</script>