<template>
    <div class="main">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    Purchases
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Purchases</h4>
                                </div>
                                <div class="card-body">
                                    <div class="">
                                        <canvas id="purchases"></canvas>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <p>Purchases from the last few months.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Sales</h4>
                                </div>
                                <div class="card-body">
                                    <div class="">
                                        <canvas id="sales"></canvas>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <p>Sales from the last few months.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            varPurchase: null,
            charPurchase: null,
            purchases: [],
            varTotalPurchase: [],
            varMonthPurchase: [],

            varSale: null,
            charSale: null,
            sales: [],
            varTotalSale: [],
            varMonthSale: [],
        };
    },
    methods: {
        getPurchases() {
            let me = this;
            let url = '/dashboard';

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {                    
                    // handle success
                    response = response.data;
                    me.purchases = response.purchases;

                    // We load the chart data.
                    me.loadPurchases();
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                });
        },
        getSales() {
            let me = this;
            let url = '/dashboard';

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {                    
                    // handle success
                    response = response.data;
                    me.sales = response.sales;

                    // We load the chart data.
                    me.loadSales();
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .finally(function () {
                    // always executed
                });
        },
        loadPurchases() {
            let me = this;            

            me.purchases.map(function (x) {
                me.varMonthPurchase.push(x.month);
                me.varTotalPurchase.push(x.total);
            });

            me.varPurchase = document.getElementById('purchases');

            me.charPurchase = new Chart(me.varPurchase, {
                type: 'bar',
                data: {
                    labels: me.varMonthPurchase,
                    datasets: [{
                        label: 'Purchases',
                        data: me.varTotalPurchase,
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        },
        loadSales() {
            let me = this;            

            me.sales.map(function (x) {
                me.varMonthSale.push(x.month);
                me.varTotalSale.push(x.total);
            });

            me.varSale = document.getElementById('sales');

            me.charSale = new Chart(me.varSale, {
                type: 'bar',
                data: {
                    labels: me.varMonthSale,
                    datasets: [{
                        label: 'Sales',
                        data: me.varTotalSale,
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    },
    mounted() {
        this.getPurchases();
        this.getSales();
    },
}
</script>