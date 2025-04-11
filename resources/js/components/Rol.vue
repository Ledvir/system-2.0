<template>
    <div class="card">
        <div class="card-header">
            <i class="cil-justify-center"></i> Roles            
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group mb-3">
                        <select class="form-select" v-model="criteria">
                            <option value="name">Name</option>
                            <option value="description">Description</option>
                        </select>
                        <input type="text" v-model="search" @keyup.enter="listRole(1, search, criteria)"
                            class="form-control" placeholder="Text to search">
                        <button class="btn btn-primary" type="submit" @click="listRole(1, search, criteria)"><span
                                class="cil-search"></span> Search</button>
                    </div>
                </div>
            </div>
            <table class="table table-striped">
                <thead>
                    <tr>                        
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="role in roleArray" :key="role.id">                        
                        <td v-text="role.name"></td>
                        <td v-text="role.description"></td>
                        <td>
                            <div v-if="role.status">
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
</template>

<script>
import Swal from 'sweetalert2';

export default {
    data() {
        return {
            role_id: 0,
            name: '',
            description: '',
            roleArray: [],
            myModal: null,
            modalTitle: '',
            actionType: 0,            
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
        listRole(page, search, criteria) {
            let me = this;
            let url = '/role?page=' + page + '&search=' + search + '&criteria=' + criteria;

            // Make a request for a user with a given ID
            axios.get(url)
                .then(function (response) {
                    // handle success
                    response = response.data;
                    me.roleArray = response.roles.data;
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
        changePage(page, search, criteria) {
            let me = this;

            // Refresh the current page.
            me.pagination.current_page = page;

            // Send the request to view the data of that page.
            me.listRole(page, search, criteria);
        }        
    },
    mounted() {
        this.listRole(1, this.search, this.criteria);        
    }
}
</script>