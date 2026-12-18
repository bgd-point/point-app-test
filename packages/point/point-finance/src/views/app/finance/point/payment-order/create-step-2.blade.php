// CREATE

@extends('core::app.layout')

@section('content')
<div id="page-content">
    <ul class="breadcrumb breadcrumb-top">
         @include('point-finance::app.finance.point.payment-order._breadcrumb')
         <li>Create step 2</li>
    </ul>
    <h2 class="sub-header">Payment Order</h2>
    @include('point-finance::app.finance.point.payment-order._menu')

    @include('core::app.error._alert')

    <div class="panel panel-default"> 
        <div class="panel-body">
            <form action="{{url('finance/point/payment-order/create-step-3')}}" method="post" class="form-horizontal form-bordered">
                {!! csrf_field() !!}
                
                <fieldset>
                    <div class="form-group">
                        <div class="col-md-12">
                            <legend><i class="fa fa-angle-right"></i> Payment Order</legend>
                        </div>
                    </div> 
                </fieldset>                
                <div class="form-group">
                    <label class="col-md-3 control-label">Payment date *</label>
                    <div class="col-md-3">
                        <input type="text" name="payment_date" class="form-control date input-datepicker" data-date-format="{{date_format_masking()}}" placeholder="{{date_format_masking()}}" value="{{date(date_format_get(), strtotime(\Carbon::now()))}}">
                    </div>
                    <div class="col-md-3">
                        <div class="input-group bootstrap-timepicker">
                            <input type="text" id="time" name="time" class="form-control timepicker">
                            <span class="input-group-btn">
                                <a href="javascript:void(0)" class="btn btn-effect-ripple btn-primary"><i class="fa fa-clock-o"></i></a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">Payment To *</label>
                    <div class="col-md-6 content-show">
                        <input type="hidden" name="person_id" value="{{$person->id}}">
                        {!! get_url_person($person->id) !!}
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">Payment Type *</label>
                    <div class="col-md-6">
                        <select id="payment_type" name="payment_type" class="selectize" style="width: 100%;" data-placeholder="Please choose">
                            <option value="cash">Cash</option>
                            <option value="bank">Bank</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">Notes</label>
                    <div class="col-md-6">
                        <input type="text" name="notes" class="form-control" value="{{old('notes')}}">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <div class="block full">
                            <div class="block-title">
                                <ul class="nav nav-tabs" data-toggle="tabs">
                                    <li><a href="#block-tabs-detail"></a></li>
                                </ul>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane active" id="block-tabs-detail">
                                    <div class="table-responsive" style="overflow-x:visible" >
                                        <table id="item-datatable" class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th style="min-width: 115px">Account *</th>
                                                    <th style="min-width: 115px">Notes*</th>
                                                    <th style="min-width: 115px" class="text-right">Amount *</th>
                                                    <th style="min-width: 150px" class="text-center">Allocation *</th>
                                                </tr>
                                            </thead>
                                            <tbody class="manipulate-row">
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="2"><input type="button" id="addItemRow" class="btn btn-primary" value="add account"></td>
                                                    <td class="text-right"><h4><b>Total Expense</b></h4></td>
                                                    <td class="text-right">
                                                        <input readonly type="hidden" id="total" name="total" class="form-control format-price text-right" value="0" />
                                                        <h4><strong><span id="totalAmount" class="format-price text-right"></span></strong></h4>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <fieldset>
                    <div class="form-group">
                        <div class="col-md-12">
                            <legend><i class="fa fa-angle-right"></i> Authorized User</legend>
                        </div>
                    </div>  
                    <div class="form-group">
                        <label class="col-md-3 control-label">Form creator *</label>
                        <div class="col-md-6 content-show">
                            {{auth()->user()->name}}
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-3 control-label">Ask approval to *</label>
                        <div class="col-md-6">
                            <select id="approval-to" name="approval_to" class="selectize" style="width: 100%;" data-placeholder="Choose one..">
                                <option></option>
                                @foreach($list_user_approval as $user_approval)
                                @if($user_approval->may('approval.point.finance.payment.order'))
                                <option value="{{$user_approval->id}}" @if(old('user_approval') == $user_approval->id) selected @endif>{{$user_approval->name}}</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                </fieldset>

                <div class="form-group">
                    <div class="col-md-6 col-md-offset-3">
                        <button type="submit" class="btn btn-effect-ripple btn-primary">Review</button>
                    </div>
                </div>
            </form>
        </div>
    </div>  
</div>

@include('framework::app.master.allocation._create')
@include('point-finance::app.finance.point.payment-order._create-coa-expense')
@stop

@section('scripts')
<script>
var item_table = initDatatable('#item-datatable');
var counter = $("#item-datatable").dataTable().fnGetNodes().length;

var coaRequests = {};
var allocationRequests = {};
var coaCache = null;
var allocationCache = null;

$('#addItemRow').on('click', function () {
    var rowIndex = counter;

    item_table.row.add([
        '<a href="javascript:void(0)" class="remove-row btn btn-danger"><i class="fa fa-trash"></i></a>',
        '<div class="@if(access_is_allowed_to_view("create.coa")) input-group @endif">'
            + '<select id="coa-id-' + rowIndex + '" name="coa_id[]" class="selectize" style="width: 100%;" data-placeholder="Choose one.." required="">'
                + '<option></option>'
                @foreach($list_coa as $coa)
                @if((request()->get('database_name') === 'p_personalfinance' || request()->get('database_name') === 'p_test')
                    && auth()->user()->name !== 'lioni'
                    && preg_match('/lioni/i', $coa->name))
                @else
                    + '<option value="{{$coa->id}}">{{ $coa->account }}</option>'
                @endif
                @endforeach
            + '</select>'
            @if(access_is_allowed_to_view('create.coa'))
            + '<span class="input-group-btn">'
                + '<a href="#modal-coa-expense" onclick="resetForm(' + rowIndex + ')" class="btn btn-effect-ripple btn-primary" data-toggle="modal">'
                    + '<i class="fa fa-plus"></i>'
                + '</a>'
            + '</span>'
            @endif
        + '</div>',
        '<input type="text" name="detail_notes[]" required="" class="form-control" value="" />',
        '<input type="text" id="amount-' + rowIndex + '" required="" name="amount[]" class="form-control format-price-alt row-total text-right calculate" value="0" />',
        '<div class="@if(access_is_allowed_to_view("create.allocation")) input-group @endif">'
            + '<select required="" id="allocation-id-' + rowIndex + '" name="allocation_id[]" class="selectize" style="width: 100%;" data-placeholder="Choose one..">'
                @foreach($list_allocation as $allocation)
                + '<option value="{{$allocation->id}}">{{$allocation->name}}</option>'
                @endforeach
            + '</select>'
            @if(access_is_allowed_to_view('create.allocation'))
            + '<span class="input-group-btn">'
                + '<a href="#modal-allocation" onclick="resetForm(' + rowIndex + ')" class="btn btn-effect-ripple btn-primary" data-toggle="modal">'
                    + '<i class="fa fa-plus"></i>'
                + '</a>'
            + '</span>'
            @endif
        + '</div>',
    ]).draw(false);

    initSelectize('#coa-id-' + rowIndex);
    initSelectize('#allocation-id-' + rowIndex);
    initFormatNumber();

    $("textarea").off("click").on("click", function () {
        $(this).select();
    });
    $("input[type='text']").off("click").on("click", function () {
        $(this).select();
    });
    $('.calculate').off('keyup').on('keyup', function () {
        calculate();
    });

    // Fetch once per session/cache; avoid racing with Blade options or modal updates
    reloadAllocation(rowIndex);
    reloadCoaExpense(rowIndex);

    counter++;
});

$('#item-datatable tbody').on('click', '.remove-row', function () {
    var $row = $(this).closest('tr');
    var rowIndex = extractRowIndex($row);

    if (rowIndex !== null) {
        if (coaRequests[rowIndex]) {
            coaRequests[rowIndex].abort();
            delete coaRequests[rowIndex];
        }
        if (allocationRequests[rowIndex]) {
            allocationRequests[rowIndex].abort();
            delete allocationRequests[rowIndex];
        }
    }

    item_table.row($row).remove().draw();
    calculate();
});

function extractRowIndex($row) {
    var id = $row.find('select[id^="coa-id-"]').attr('id') || '';
    var match = id.match(/^coa-id-(\d+)$/);
    return match ? match[1] : null;
}

$(document).on("keypress", 'form', function (e) {
    var code = e.keyCode || e.which;
    if (code == 13) {
        e.preventDefault();
        return false;
    }
});

$('.calculate').keyup(function () {
    calculate();
});

$(function () {
    calculate();
});

function calculate() {
    var rows = $("#item-datatable").dataTable().fnGetNodes();
    var total = 0;
    for (var i = 0; i < rows.length; i++) {
        total += dbNum($(rows[i]).find(".row-total").val());
    }
    $('#total').val(appNum(total));
    $('#totalAmount').html(appNum(total));
}

function applySelectizeOptions(selectize, list, preserveValue) {
    if (!selectize || !Array.isArray(list)) return;

    var currentValue = preserveValue || selectize.getValue();
    selectize.clearOptions();
    selectize.addOption(list);
    selectize.refreshOptions(false);

    if (currentValue) {
        selectize.setValue(currentValue, true);
    }
}

function addNewAllocationInSelectize(index, result) {
    // Cancel any in-flight allocation reload for this row so it cannot overwrite the new item
    if (allocationRequests[index]) {
        allocationRequests[index].abort();
        delete allocationRequests[index];
    }

    var $target = $('#allocation-id-' + index);
    if ($target.length && $target[0].selectize) {
        var selectize = $target[0].selectize;
        selectize.addOption({ value: result.code, text: result.name });
        selectize.addItem(result.code);
    }

    if (Array.isArray(allocationCache)) {
        var exists = allocationCache.some(function (item) {
            return String(item.value) === String(result.code);
        });
        if (!exists) {
            allocationCache.push({ value: result.code, text: result.name });
        }
    }

    for (var i = 0; i < counter; i++) {
        if (i != index) {
            var $other = $('#allocation-id-' + i);
            if ($other.length && $other[0].selectize) {
                $other[0].selectize.addOption({ value: result.code, text: result.name });
            }
        }
    }
}

function reloadAllocation(rowIndex, forceRefresh) {
    var $select = $('#allocation-id-' + rowIndex);
    if (!$select.length || !$select[0].selectize) return;

    var selectize = $select[0].selectize;

    if (allocationCache && !forceRefresh) {
        applySelectizeOptions(selectize, allocationCache);
        return;
    }

    if (allocationRequests[rowIndex]) {
        allocationRequests[rowIndex].abort();
    }

    var requestSeq = (allocationRequests[rowIndex] ? allocationRequests[rowIndex]._seq : 0) + 1;

    allocationRequests[rowIndex] = $.ajax({
        url: "{{URL::to('master/allocation/list')}}",
        success: function (data) {
            var $current = $('#allocation-id-' + rowIndex);
            if (!$current.length || !$current[0].selectize) return;
            if (!allocationRequests[rowIndex] || allocationRequests[rowIndex]._seq !== requestSeq) return;

            var list = Array.isArray(data.lists) ? data.lists : [];
            allocationCache = list;
            applySelectizeOptions($current[0].selectize, list);
        },
        error: function (xhr, status) {
            if (status !== 'abort') {
                // Keep Blade-rendered options intact on error
            }
        },
        complete: function () {
            if (allocationRequests[rowIndex] && allocationRequests[rowIndex]._seq === requestSeq) {
                delete allocationRequests[rowIndex];
            }
        }
    });
    allocationRequests[rowIndex]._seq = requestSeq;
}

function resetForm(index) {
    $("#button-coa").html("Save");
    $("#name-coa").val("");
    $("#index").val(index);
    $("#button-allocation").html("Save");
    $("#name-allocation").val("");
}

function addNewCoaInSelectize(index, result) {
    // Cancel any in-flight COA reload for this row so it cannot overwrite the new item
    if (coaRequests[index]) {
        coaRequests[index].abort();
        delete coaRequests[index];
    }

    var $target = $('#coa-id-' + index);
    if ($target.length && $target[0].selectize) {
        var selectize = $target[0].selectize;
        selectize.addOption({ value: result.code, text: result.name });
        selectize.addItem(result.code);
    }

    if (Array.isArray(coaCache)) {
        var exists = coaCache.some(function (item) {
            return String(item.value) === String(result.code);
        });
        if (!exists) {
            coaCache.push({ value: result.code, text: result.name });
        }
    }

    for (var i = 0; i < counter; i++) {
        if (i != index) {
            var $other = $('#coa-id-' + i);
            if ($other.length && $other[0].selectize) {
                $other[0].selectize.addOption({ value: result.code, text: result.name });
            }
        }
    }
}

function reloadCoaExpense(rowIndex, forceRefresh) {
    var $select = $('#coa-id-' + rowIndex);
    if (!$select.length || !$select[0].selectize) return;

    var selectize = $select[0].selectize;

    if (coaCache && !forceRefresh) {
        applySelectizeOptions(selectize, coaCache);
        return;
    }

    if (coaRequests[rowIndex]) {
        coaRequests[rowIndex].abort();
    }

    var requestSeq = (coaRequests[rowIndex] ? coaRequests[rowIndex]._seq : 0) + 1;

    coaRequests[rowIndex] = $.ajax({
        url: '{{url("master/coa/ajax/list/position/expense")}}',
        success: function (data) {
            var $current = $('#coa-id-' + rowIndex);
            if (!$current.length || !$current[0].selectize) return;
            if (!coaRequests[rowIndex] || coaRequests[rowIndex]._seq !== requestSeq) return;

            var list = Array.isArray(data.lists) ? data.lists : [];
            coaCache = list;
            applySelectizeOptions($current[0].selectize, list);
        },
        error: function (xhr, status) {
            if (status !== 'abort') {
                swal('Failed', 'Something went wrong');
            }
        },
        complete: function () {
            if (coaRequests[rowIndex] && coaRequests[rowIndex]._seq === requestSeq) {
                delete coaRequests[rowIndex];
            }
        }
    });
    coaRequests[rowIndex]._seq = requestSeq;
}
</script>
@stop