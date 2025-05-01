<template>
    <div class="card">
        <div class="card-header">
            <i class="cil-justify-center"></i> Sales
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
                                            class="cil-file"></span></button>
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
    },
    mounted() {
        this.listSale(1, this.search, this.criteria);
    }
}
</script>