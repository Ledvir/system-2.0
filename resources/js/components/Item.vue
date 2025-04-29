<template>
    <div class="card">
        <div class="card-header">
            <i class="cil-justify-center"></i> Items
            <!-- Button trigger modal -->
            <button @click="openModal('item', 'register')" type="button" class="btn btn-primary"><span
                    class="cil-plus"></span> New</button>&nbsp;
            <button @click="loadPdf()" type="button" class="btn btn-info"><span class="cil-file"></span> Report</button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group mb-3">
                        <select class="form-select" v-model="criteria">
                            <option value="name">Name</option>
                            <option value="description">Description</option>
                        </select>
                        <input type="text" v-model="search" @keyup.enter="listItem(1, search, criteria)"
                            class="form-control" placeholder="Text to search">
                        <button class="btn btn-primary" type="submit" @click="listItem(1, search, criteria)"><span
                                class="cil-search"></span> Search</button>
                    </div>
                </div>
            </div>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Options</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Sale Price</th>
                        <th>Stock</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in itemArray" :key="item.id">
                        <td>
                            <!-- Button trigger modal -->
                            <button @click="openModal('item', 'update', item)" type="button"
                                class="btn btn-warning"><span class="cil-pencil"></span></button> &nbsp;
                            <template v-if="item.status">
                                <button type="button" class="btn btn-danger" @click="deactivateItem(item.id)"><span
                                        class="cil-trash"></span></button>
                            </template>
                            <template v-else>
                                <button type="button" class="btn btn-info" @click="activateItem(item.id)"><span
                                        class="cil-check"></span></button>
                            </template>
                        </td>
                        <td v-text="item.code"></td>
                        <td v-text="item.name"></td>
                        <td v-text="item.category_name"></td>
                        <td v-text="item.sale_price"></td>
                        <td v-text="item.stock"></td>
                        <td v-text="item.description"></td>
                        <td>
                            <div v-if="item.status">
                                <span class="badge text-bg-success">Active</span>
                            </div>
                            <div v-else>
                                <span class="badge text-bg-danger">Disabled</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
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
                            <label for="inputEmail3" class="col-sm-2 col-form-label">Category</label>
                            <div class="col-sm-10">
                                <select class="form-select" aria-label="Default select example" v-model="category_id">
                                    <option value="0" disabled>Select</option>
                                    <option v-for="category in categoryArray" :key="category.id" :value="category.id"
                                        v-text="category.name"></option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail3" class="col-sm-2 col-form-label">Code</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputEmail3" v-model="code">
                                <vue3-barcode :value="code" :height="50" :options="{ format: 'EAN-13' }" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail3" class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputEmail3" v-model="name">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail3" class="col-sm-2 col-form-label">Sale Price</label>
                            <div class="col-sm-10">
                                <input type="number" class="form-control" id="inputEmail3" v-model="sale_price">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail3" class="col-sm-2 col-form-label">Stock</label>
                            <div class="col-sm-10">
                                <input type="number" class="form-control" id="inputEmail3" v-model="stock">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="description" class="col-sm-2 col-form-label">Description</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" v-model="description">
                            </div>
                        </div>
                        <div class="row-mb-3" v-show="itemError">
                            <div class="text-center">
                                <div v-for="error in errorDisplayMessageItem" :key="error" v-text="error"
                                    class="text-danger"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="closeModal()">Close</button>
                    <button type="button" class="btn btn-primary" v-if="actionType == 1" @click="registerItem()">Save
                        changes</button>
                    <button type="button" class="btn btn-primary" v-if="actionType == 2"
                        @click="updateItem()">Update</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Swal from 'sweetalert2';
import Vue3Barcode from 'vue3-barcode'

export default {
    data() {
        return {
            item_id: 0,
            category_id: 0,
            category_name: '',
            code: '',
            name: '',
            sale_price: 0,
            stock: 0,
            description: '',
            itemArray: [],
            myModal: null,
            modalTitle: '',
            actionType: 0,
            itemError: 0,
            errorDisplayMessageItem: [],
            pagination: {
                'current_page': 0,
                'from': 0,
                'last_page': 0,
                'per_page': 0,
                'to': 0,
                'total': 0,
            },
            offset: 3,
            criteria: 'name',
            search: '',
            categoryArray: []
        }
    },
    components: {
        Vue3Barcode,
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
        listItem(page, search, criteria) {
            let me = this;
            let url = '/item?page=' + page + '&search=' + search + '&criteria=' + criteria;

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success
                    response = response.data;
                    me.itemArray = response.items.data;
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
        loadPdf() {
            window.open('http://system-2.0.test/item/listPdf', '_blank');
        },
        selectCategory() {
            let me = this;
            let url = '/category/selectCategory';

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success
                    // console.log(response);
                    response = response.data;
                    me.categoryArray = response.categories;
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
            me.listItem(page, search, criteria);
        },
        registerItem() {
            if (this.validateItem()) {
                return;
            }

            let me = this;

            axios.post('/item/store', {
                'category_id': this.category_id,
                'code': this.code,
                'name': this.name,
                'stock': this.stock,
                'sale_price': this.sale_price,
                'description': this.description,
            }).then(function (response) {
                me.closeModal();
                me.listItem(1, '', 'name');
            }).catch(function (error) {
                console.log(error);
            });
        },
        updateItem() {
            if (this.validateItem()) {
                return;
            }

            let me = this;

            axios.put('/item/update', {
                'category_id': this.category_id,
                'code': this.code,
                'name': this.name,
                'stock': this.stock,
                'sale_price': this.sale_price,
                'description': this.description,
                'id': this.item_id
            }).then(function (response) {
                me.closeModal();
                me.listItem(1, '', 'name');
            }).catch(function (error) {
                console.log(error);
            });
        },
        deactivateItem(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
                title: "Are you sure you want to deactivate this item?",
                text: "You will be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, deactivate it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    let me = this;

                    axios.put('/item/destroy', {
                        'id': id
                    }).then(function (response) {
                        me.listItem(1, '', 'name');
                        swalWithBootstrapButtons.fire({
                            title: "Deactivated!",
                            text: "The item has been successfully deactivated.",
                            icon: "success"
                        });
                    }).catch(function (error) {
                        console.log(error);
                    });

                } else if (
                    /* Read more about handling dismissals below */
                    result.dismiss === Swal.DismissReason.cancel
                ) {

                }
            });
        },
        activateItem(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
                title: "Are you sure you want to activate this item?",
                text: "You will be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, activate it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    let me = this;

                    axios.put('/item/restore', {
                        'id': id
                    }).then(function (response) {
                        me.listItem(1, '', 'name');
                        swalWithBootstrapButtons.fire({
                            title: "Activated!",
                            text: "The item has been successfully activated.",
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
        validateItem() {
            this.itemError = 0;
            this.errorDisplayMessageItem = [];

            if (this.category_id == 0) {
                this.errorDisplayMessageItem.push('Select a category.');
            }

            if (!this.name) {
                this.errorDisplayMessageItem.push('The item name cannot be empty.');
            }

            if (!this.stock) {
                this.errorDisplayMessageItem.push('The item\'s stock must be a number and cannot be empty.');
            }

            if (!this.sale_price) {
                this.errorDisplayMessageItem.push('The item\'s selling price must be a number and cannot be empty.');
            }

            if (this.errorDisplayMessageItem.length) {
                this.itemError = 1;
            }

            return this.itemError;
        },
        closeModal() {
            this.myModal.hide();
            this.modalTitle = '';
            this.category_id = 0;
            this.category_name = '';
            this.code = '';
            this.name = '';
            this.sale_price = 0;
            this.stock = 0;
            this.description = '';
            this.itemError = 0;
        },
        openModal(model, action, data = []) {
            switch (model) {
                case 'item':
                    switch (action) {
                        case 'register':
                            this.myModal.show();
                            this.modalTitle = 'Register Item';
                            this.category_id = 0;
                            this.category_name = '';
                            this.code = '';
                            this.name = '';
                            this.sale_price = 0;
                            this.stock = 0;
                            this.description = '';
                            this.actionType = 1;
                            break;

                        case 'update':
                            // console.log(data);
                            this.myModal.show();
                            this.modalTitle = 'Update Item';
                            this.actionType = 2;
                            this.item_id = data['id'];
                            this.category_id = data['category_id'];
                            this.code = data['code'];
                            this.name = data['name'];
                            this.stock = data['stock'];
                            this.sale_price = data['sale_price'];
                            this.description = data['description'];
                        default:
                            break;
                    }
                    break;

                default:
                    break;
            }
            this.selectCategory();
        }
    },
    mounted() {
        this.listItem(1, this.search, this.criteria);
        this.myModal = new coreui.Modal(document.getElementById("exampleModal"));
    }
}
</script>