<template>
    <div class="card">
        <div class="card-header">
            <i class="cil-justify-center"></i> Sales
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary" @click="showDetail()"><span class="cil-plus"></span>
                New</button>
        </div>
        <!-- Listing -->
        <template v-if="listing == 1">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group mb-3">
                            <select class="form-select" v-model="criteria">
                                <option value="receipt_type">Receipt Type</option>
                                <option value="receipt_number">Receipt Number</option>
                                <option value="datetime">Datetime</option>
                            </select>
                            <input type="text" v-model="search" @keyup.enter="listSale(1, search, criteria)"
                                class="form-control" placeholder="Text to search">
                            <button class="btn btn-primary" type="submit" @click="listSale(1, search, criteria)"><span
                                    class="cil-search"></span>
                                Search</button>
                        </div>
                    </div>
                </div>
                <div>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Options</th>
                                <th>User</th>
                                <th>Customer</th>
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
                            <tr v-for="sale in saleArray" :key="sale.id">
                                <td>
                                    <!-- Button trigger modal -->
                                    <button @click="seeSale(sale.id)" type="button" class="btn btn-success"><span
                                            class="cil-circle"></span></button> &nbsp;
                                    <button @click="pdfSale(sale.id)" type="button" class="btn btn-info"><span
                                            class="cil-file"></span></button> &nbsp;
                                    <template v-if="sale.status == 'Registered'">
                                        <button type="button" class="btn btn-danger"
                                            @click="deactivateSale(sale.id)"><span class="cil-trash"></span></button>
                                    </template>
                                </td>
                                <td v-text="sale.user"></td>
                                <td v-text="sale.name"></td>
                                <td v-text="sale.receipt_type"></td>
                                <td v-text="sale.receipt_series"></td>
                                <td v-text="sale.receipt_number"></td>
                                <td v-text="sale.datetime"></td>
                                <td v-text="sale.total"></td>
                                <td v-text="sale.tax"></td>
                                <td v-text="sale.status"></td>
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
        </template>
        <!-- End listing -->
        <!-- Detail -->
        <template v-else-if="listing == 0">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-9">
                        <label for="supplier" class="form-label">Customer(*)</label>
                        <v-select @search="selectCustomer" label="name" :options="customerArray"
                            placeholder="Search customers..." @update:modelValue="getCustomerData"></v-select>
                    </div>
                    <div class="col-md-3">
                        <label for="tax" class="form-label">Tax(*)</label>
                        <input type="text" class="form-control" id="tax" v-model="tax">
                    </div>
                    <div class="col-md-4">
                        <label for="receipt_type" class="form-label">Receipt Type(*)</label>
                        <select id="receipt_type" class="form-select" v-model="receipt_type">
                            <option selected value="0">Choose...</option>
                            <option value="TICKET">Ticket</option>
                            <option value="BILL">Bill</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="receipt_series" class="form-label">Receipt Series</label>
                        <input type="text" class="form-control" id="receipt_series" placeholder="000x"
                            v-model="receipt_series">
                    </div>
                    <div class="col-md-4">
                        <label for="receipt_number" class="form-label">Receipt Number(*)</label>
                        <input type="text" class="form-control" id="receipt_number" placeholder="000xx"
                            v-model="receipt_number">
                    </div>
                    <div class="col-md-12">
                        <div class="" v-show="saleError">
                            <div class="text-center">
                                <div v-for="error in errorDisplayMessageSale" :key="error" v-text="error"
                                    class="text-danger"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="price" class="form-label">Item <span style="color:red;"
                                v-show="item_id == 0">(*Select)</span></label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Enter item" aria-label="Item"
                                aria-describedby="button-addon2" v-model="code" @keyup.enter="searchItem()">
                            <button class="btn btn-primary" type="button" id="button-addon2"
                                @click="openModal">...</button>
                            <input type="text" name="" id="" readonly class="form-control" v-model="item">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="price" class="form-label">Price <span style="color:red;"
                                v-show="price == 0">(*Enter)</span></label>
                        <input type="number" class="form-control" id="price" step="any" value="0" v-model="price">
                    </div>
                    <div class="col-md-2">
                        <label for="quantity" class="form-label">Quantity <span style="color: red;"
                                v-show="quantity == 0">(*Enter)</span></label>
                        <input type="number" class="form-control" id="quantity" value="0" v-model="quantity">
                    </div>
                    <div class="col-md-2">
                        <label for="discount" class="form-label">Discount</label>
                        <input type="number" class="form-control" id="discount" value="0" v-model="discount">
                    </div>
                    <div class="col-md-2 mt-4">
                        <button type="button" class="btn btn-success form-control" @click="addDetail()"><span
                                class="cil-plus"></span>
                        </button>
                    </div>
                </div>
                <div class="row border">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Options</th>
                                    <th>Item</th>
                                    <th>price</th>
                                    <th>Quantity</th>
                                    <th>Discount</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody v-if="detailArray.length">
                                <tr v-for="(detail, index) in detailArray" :key="detail.id">
                                    <td>
                                        <button type="button" class="btn btn-danger" @click="deleteDetail(index)"><span
                                                class="cil-trash"></span></button>
                                    </td>
                                    <td v-text="detail.item"></td>
                                    <td>
                                        <input type="number" name="" id="" class="form-control" v-model="detail.price">
                                    </td>
                                    <td>
                                        <span style="color:red;" v-show="detail.quantity > detail.stock">Stock: {{
                                            detail.stock }}</span>
                                        <input type="number" name="" id="" class="form-control"
                                            v-model="detail.quantity">
                                    </td>
                                    <td>
                                        <span style="color:red;"
                                            v-show="detail.discount > (detail.price * detail.quantity)">Higher
                                            discount</span>
                                        <input type="number" name="" id="" class="form-control"
                                            v-model="detail.discount">
                                    </td>
                                    <td>
                                        {{ detail.price * detail.quantity - detail.discount }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" align="right"><strong>Subtotal</strong></td>
                                    <td>$ {{ subtotal = (total - totalTax).toFixed(2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="5" align="right"><strong>Total tax:</strong></td>
                                    <td>$ {{ totalTax = ((total * tax / (1 + tax))).toFixed(2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="5" align="right"><strong>Net total:</strong></td>
                                    <td>$ {{ total = calculateTotal }}</td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <tr>
                                    <td colspan="6">There are no items added.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-block">
                    <button class="btn btn-secondary me-md-2" type="button" @click="hideDetail()">Close</button>
                    <button class="btn btn-primary" type="button" @click="registerSale()">Register Sale</button>
                </div>
            </div>
        </template>
        <!-- End detail -->
        <!-- See Purchase -->
        <template v-else>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-9">
                        <label for="customer" class="form-label">Customer</label>
                        <p v-text="customer"></p>
                    </div>
                    <div class="col-md-3">
                        <label for="tax" class="form-label">Tax</label>
                        <p v-text="tax"></p>
                    </div>
                    <div class="col-md-4">
                        <label for="receipt_type" class="form-label">Receipt Type</label>
                        <p v-text="receipt_type"></p>
                    </div>
                    <div class="col-md-4">
                        <label for="receipt_series" class="form-label">Receipt Series</label>
                        <p v-text="receipt_series"></p>
                    </div>
                    <div class="col-md-4">
                        <label for="receipt_number" class="form-label">Receipt Number</label>
                        <p v-text="receipt_number"></p>
                    </div>
                </div>
                <div class="row border">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>price</th>
                                    <th>Quantity</th>
                                    <th>Discount</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody v-if="detailArray.length">
                                <tr v-for="detail in detailArray" :key="detail.id">
                                    <td v-text="detail.item"></td>
                                    <td v-text="detail.price"></td>
                                    <td v-text="detail.quantity"></td>
                                    <td v-text="detail.discount"></td>
                                    <td>{{ detail.price * detail.quantity - discount }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4" align="right"><strong>Subtotal</strong></td>
                                    <td>$ {{ subtotal = (total - totalTax).toFixed(2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4" align="right"><strong>Total tax:</strong></td>
                                    <td>$ {{ totalTax = (total * tax).toFixed(2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4" align="right"><strong>Net total:</strong></td>
                                    <td>$ {{ total }}</td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <tr>
                                    <td colspan="5">There are no items added.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-block">
                    <button class="btn btn-secondary me-md-2" type="button" @click="hideDetail()">Close</button>
                </div>
            </div>
        </template>
        <!-- End See Purchase -->
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel" v-text="modalTitle"></h5>
                    <button type="button" class="btn-close" @click="closeModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <select class="form-select" v-model="Icriteria">
                                    <option value="name">Name</option>
                                    <option value="description">Description</option>
                                    <option value="code">Code</option>
                                </select>
                                <input type="text" v-model="searchI" @keyup.enter="listItem(searchI, Icriteria)"
                                    class="form-control" placeholder="Text to search">
                                <button class="btn btn-primary" type="submit"
                                    @click="listItem(searchI, Icriteria)"><span class="cil-search"></span>
                                    Search</button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Options</th>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Sale Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in itemArray" :key="item.id">
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-success"
                                            @click="addModalDetail(item)"><span class="cil-check"></span></button>
                                    </td>
                                    <td v-text="item.code"></td>
                                    <td v-text="item.name"></td>
                                    <td v-text="item.category_name"></td>
                                    <td v-text="item.sale_price"></td>
                                    <td v-text="item.stock"></td>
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
                    </div>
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
            sale_id: 0,
            customer_id: 0,
            customer: '',
            receipt_type: 'TICKET',
            receipt_series: '',
            receipt_number: '',
            tax: 0.18,
            total: 0.0,
            totalTax: 0.0,
            subtotal: 0.0,
            saleArray: [],
            customerArray: [],
            detailArray: [],
            listing: 1,
            myModal: null,
            modalTitle: '',
            actionType: 0,
            saleError: 0,
            errorDisplayMessageSale: [],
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
            Icriteria: 'name',
            searchI: '',
            itemArray: [],
            item_id: 0,
            code: '',
            item: '',
            price: 0,
            quantity: 0,
            discount: 0,
            stock: 0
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
        },
        calculateTotal: function () {
            let result = 0.0;
            for (let i = 0; i < this.detailArray.length; i++) {
                result = result + (this.detailArray[i].price * this.detailArray[i].quantity - this.detailArray[i].discount)

            }
            return result;
        }
    },
    methods: {
        listSale(page, search, criteria) {
            let me = this;
            let url = '/sale?page=' + page + '&search=' + search + '&criteria=' + criteria;

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success
                    response = response.data;
                    me.saleArray = response.sales.data;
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
        selectCustomer(search, loading) {
            let me = this;
            loading(true);

            let url = '/customer/selectCustomer?filter=' + search;

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success                    
                    response = response.data;
                    q: search
                    me.customerArray = response.customers;
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                    loading(false);
                });
        },
        getCustomerData(val1) {
            let me = this;
            me.loading = true;
            me.customer_id = val1.id;
        },
        searchItem() {
            let me = this;
            let url = '/item/searchItemSale?filter=' + me.code;

            axios.get(url).then(function (response) {
                response = response.data;
                me.itemArray = response.items;

                if (me.itemArray.length > 0) {
                    me.item = me.itemArray[0]['name'];
                    me.item_id = me.itemArray[0]['id'];
                    me.price = me.itemArray[0]['sale_price'];
                    me.stock = me.itemArray[0]['stock'];
                } else {
                    me.item = 'There is no item';
                    me.item_id = 0;
                }
            })
        },
        pdfSale(id) {            
            window.open('http://system-2.0.test/sale/pdf/' + id, '_blank');
        },
        changePage(page, search, criteria) {
            let me = this;

            // Refresh the current page.
            me.pagination.current_page = page;

            // Send the request to view the data of that page.
            me.listSale(page, search, criteria);
        },
        find(id) {
            let sw = 0;
            for (let i = 0; i < this.detailArray.length; i++) {
                if (this.detailArray[i].item_id == id) {
                    sw = true;
                }

            }
            return sw;
        },
        deleteDetail(index) {
            let me = this;
            me.detailArray.splice(index, 1);
        },
        addDetail() {
            let me = this;

            if (me.item_id == 0 || me.quantity == 0 || me.price == 0) {

            } else {
                if (me.find(me.item_id)) {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "This article has already been added.",
                        // footer: '<a href="#">Why do I have this issue?</a>'
                    });
                } else {
                    if (me.quantity > me.stock) {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Out of stock!",
                        });
                    } else {
                        me.detailArray.push({
                            item_id: me.item_id,
                            item: me.item,
                            quantity: me.quantity,
                            price: me.price,
                            discount: me.discount,
                            stock: me.stock
                        });

                        me.code = '';
                        me.item_id = 0;
                        me.item = "";
                        me.quantity = 0;
                        me.price = 0;
                        me.discount = 0;
                        me.stock = 0
                    }
                }
            }
        },
        addModalDetail(data = []) {
            let me = this;

            if (me.find(data['id'])) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "This article has already been added.",
                    // footer: '<a href="#">Why do I have this issue?</a>'
                });
            } else {
                me.detailArray.push({
                    item_id: data['id'],
                    item: data['name'],
                    quantity: 1,
                    price: data['sale_price'],
                    discount: 0,
                    stock: data['stock']
                });
            }
        },
        listItem(search, criteria) {
            let me = this;
            let url = '/item/listItemSale?search=' + search + '&criteria=' + criteria;

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success
                    response = response.data;
                    me.itemArray = response.items.data;
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                });
        },
        registerSale() {
            if (this.validateSale()) {
                return;
            }

            let me = this;

            axios.post('/sale/store', {
                'customer_id': this.customer_id,
                'receipt_type': this.receipt_type,
                'receipt_series': this.receipt_series,
                'receipt_number': this.receipt_number,
                'tax': this.tax,
                'total': this.total,
                'data': this.detailArray,
            }).then(function (response) {
                me.listing = 1;
                me.listSale(1, '', 'receipt_number');
                me.customer_id = 0;
                me.receipt_type = 'TICKET';
                me.receipt_series = '';
                me.receipt_number = '';
                me.tax = 0.18;
                me.total = 0.0;
                me.item_id = '';
                me.item = '';
                me.quantity = 0;
                me.price = 0;
                me.stock = 0;
                me.code = '';
                me.discount = 0;
                me.detailArray = [];
                window.open('http://system-2.0.test/sale/pdf/' + response.data.id, '_blank');
            }).catch(function (error) {
                console.log(error);
            });
        },
        validateSale() {
            let me = this;
            me.saleError = 0;
            me.errorDisplayMessageSale = [];
            let ite;

            me.detailArray.map(function (x) {
                if (x.quantity > x.stock) {
                    ite = x.item + " with insufficient stock"
                    me.errorDisplayMessageSale.push(ite);
                }
            })

            if (me.customer_id == 0) {
                me.errorDisplayMessageSale.push('Select a customer.');
            }

            if (me.receipt_type == 0) {
                me.errorDisplayMessageSale.push('Select the receipt.');
            }

            if (!me.receipt_number) {
                me.errorDisplayMessageSale.push('Enter the receipt number.');
            }

            if (!me.tax) {
                me.errorDisplayMessageSale.push('Enter the sale tax.');
            }

            if (me.detailArray.length <= 0) {
                me.errorDisplayMessageSale.push('Enter details.');
            }

            if (me.errorDisplayMessageSale.length) {
                me.saleError = 1;
            }

            return me.saleError;
        },
        showDetail() {
            let me = this;
            me.listing = 0;

            me.supplier_id = 0;
            me.receipt_type = 'TICKET';
            me.receipt_series = '';
            me.receipt_number = '';
            me.tax = 0.18;
            me.total = 0.0;
            me.item_id = '';
            me.item = '';
            me.quantity = 0;
            me.price = 0;
            me.detailArray = [];
        },
        hideDetail() {
            this.saleError = 0;
            this.listing = 1;
        },
        seeSale(id) {
            let me = this;

            this.listing = 2;

            // Obtain purchase data
            let saleArrayT = [];
            let url = '/sale/getHeader?id=' + id;

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success
                    response = response.data;
                    saleArrayT = response.sale;

                    me.customer = saleArrayT[0]['name'];
                    me.receipt_type = saleArrayT[0]['receipt_type'];
                    me.receipt_series = saleArrayT[0]['receipt_series'];
                    me.receipt_number = saleArrayT[0]['receipt_number'];
                    me.tax = saleArrayT[0]['tax'];
                    me.total = saleArrayT[0]['total'];
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                });

            // Get the details data
            let urld = '/sale/getDetails?id=' + id;

            // Make a request for a user with a given ID
            axios.get(urld)
                .then(function (response) {
                    // handle success
                    response = response.data;
                    me.detailArray = response.details;
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                });
        },
        closeModal() {
            this.myModal.hide();
            this.modalTitle = '';
        },
        openModal() {
            this.itemArray = [];
            this.myModal.show();
            this.modalTitle = 'Select one or more items.';
        },
        deactivateSale(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
                title: "Are you sure you want to cancel this sale?",
                text: "You will be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, cancel it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    let me = this;

                    axios.put('/sale/destroy', {
                        'id': id
                    }).then(function (response) {
                        me.listSale(1, '', 'name');
                        swalWithBootstrapButtons.fire({
                            title: "Canceled!",
                            text: "The sale has been successfully canceled.",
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
        this.listSale(1, this.search, this.criteria);
        this.myModal = new coreui.Modal(document.getElementById("exampleModal"));
    }
}
</script>