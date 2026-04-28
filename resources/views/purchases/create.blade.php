@extends('layout.app')

@push('styles')
<!-- <link href="{{asset('datatable/bootstrap.min.css')}}" rel="stylesheet"> -->
<!-- <link href="{{asset('datatable/dataTables.bootstrap5.min.css')}}" rel="stylesheet"> -->
@endpush


@section('content')



<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-corner-up-left icon-lg ml-2 mr-n2 text-muted d-lg-none" id="backToChatList">
                        <polyline points="9 14 4 9 9 4"></polyline>
                        <path d="M20 20v-7a4 4 0 0 0-4-4H4"></path>
                    </svg>
                    <!-- <figure class="mb-0 ml-2">
                                        <img src="https://via.placeholder.com/37x37" class="img-sm rounded-circle" alt="image">
                                        <div class="status online"></div>
                                        <div class="status online"></div>
                                    </figure> -->
                    <div>
                        <!-- <p>Mariana Zenha</p> -->
                        <h5 class="text-muted">ثبت خریدها</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mr-n1">
                    <button type="button" onclick="window.history.back();" class="btn btn-danger mb-1 mb-md-0">@lang('layout.Back')</button>
                </div>
            </div>

            <form action="{{route('purchases.store')}}" method="post" enctype="multipart/form-data " id="app">
                @csrf
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.Name')</label>
                            <select name="supplier_id" id="">
                                <option value="">خریدار را انتخاب نمایید.</option>
                                @foreach($suppliers as $supplier)
                                <option value="{{$supplier->id}}">{{$supplier->name}}</option>

                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.purchase_date')</label>
                            <input type="text" name="purchase_date" class="form-control date" placeholder="@lang('layout.purchase_date')">
                        </div>

                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.number')</label>
                            <input type="string" name="number" class="form-control @error('number')is-invalid @enderror" placeholder="@lang('layout.number')">
                        </div>

                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label class="control-label">@lang('layout.description')</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>

                    </div>


                </div>

                <div class="row">

                    <table id="table_content" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th style="min-width: 300px">جنس</th>

                                <th>تعداد </th>
                                <th>قیمت</th>
                                <th></th>
                                <th></th>

                            </tr>
                        </thead>
                        <tbody>
                           <tr v-for="(row, index) in inventories" :key="index">
                                <td>@{{ index + 1 }}</td>

                                <!-- انتخاب جنس -->
                                <td>
                                    <v-select 
                                        label="name"
                                        v-model="row.item"
                                        :options="temp_items"
                                        @search="onItemSearch"
                                        @click.native="addNew(index)"
                                    ></v-select>

                                    <input type="hidden" :name="'item_id[' + index + ']'" :value="row.item ? row.item.id : null">
                                </td>

                                <!-- مقدار -->
                                <td>
                                    <input 
                                        type="number" 
                                        class="form-control" 
                                        v-model.number="row.qty"
                                        @keyup="addNew(index)"
                                        @click="addNew(index)"
                                        :name="'qty[' + index + ']'"
                                    >
                                </td>

                                <!-- قیمت -->
                                <td>
                                    <input 
                                        type="number" 
                                        class="form-control" 
                                        v-model.number="row.price"
                                        @keyup="addNew(index)"
                                        @click="addNew(index)"
                                        :name="'price[' + index + ']'"
                                    >
                                </td>

                                <!-- مجموع -->
                                <td>
                                    @{{ rowTotal(row) }}
                                </td>

                                <!-- حذف -->
                                <td>
                                    <span style="cursor:pointer" v-if="index >= 0" @click="deleteItem(index)">
                                             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16" style="color:red">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"></path>
                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"></path>
                            </svg>
                                    </span>
                                </td>
                            </tr>

                            <!-- جمع کل -->
                            <tr>
                                <td colspan="6" class="text-right">
                                    <strong>جمع کل: @{{ grandTotal }}</strong>
                                </td>
                            </tr>
                            
                          

                        </tbody>
                    </table>


                </div>



                <div class="row">
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary submit">@lang('layout.Save')</button>
                        <a href="{{route('purchases.index')}}" class="btn btn-secondary">@lang('layout.Cancel')</a>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>





@endsection

@push('scripts')
<script type="text/javascript">
   Vue.component('v-select', VueSelect.VueSelect);

var items = @json($items);

var v = new Vue({
    el: '#app',
    data: {
        inventories: [
            { item: null, qty: null, price: null }
        ],
        temp_items: items
    },

    methods: {
             addNew(index) {
        //   this.temp_items = [];
          if (index != null) {
              if (this.inventories[index + 1] == undefined) {
                // this.temp_items = [];
                this.inventories.push({
                  item: null
                });
              }
          }

        },

        deleteItem(index) {
            this.inventories.splice(index, 1);
        },

        rowTotal(row) {
            return (row.qty || 0) * (row.price || 0);
        }
    },

    computed: {
        grandTotal() {
            return this.inventories.reduce((sum, row) => {
                return sum + this.rowTotal(row);
            }, 0);
        }
    }
});

</script>

@endpush