<div id="staff_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $title; ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record_new_salary" role="form" action="#" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#staff_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#elementsalaire"><?php echo $this->lang->line('elementsalaire'); ?></a></li>
        </ul>


        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="staff_general_info" class="tab-pane active"> 
                <input type="hidden" name="recordID" id="recordID" value="<?php if (isset($record)) echo $record->id; ?>" />
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("staffe"); ?></label>
                            <div class="col-sm-7 controls">
                                <select onchange="display_employe_details(this)" id="sal_listpersonnelle" name="sal_listpersonnelle" placeholder="<?php echo $this->lang->line('listpersonnelle'); ?>" class="width-100 validate[required]">
                                    <option></option>
                                    <?php $rsEmployee->getSelectOption("nompren", NULL, array("tel", "email", "salaireBase", "picture")); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="staff_tel" placeholder="<?php echo $this->lang->line('tel'); ?>" name="staff_tel" type="text" class="validate[maxSize[32]]">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="staff_email" value="<?php if (isset($record)) echo $record->email; ?>" name="staff_email" type="text" placeholder="example@gmail.com" class="validate[maxSize[64], custom[email]]">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('salairenet'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="netSalary"  disabled name="netSalary" type="text" placeholder="0,00" class="">
                            </div>
                        </div>

                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:">
                                <div id="staff_imgpreviewcontenair" data-imgFolder = "" style="width: 175px; height: 175px; margin: 0; overflow: hidden;" class="thumbnail">

                                    <img  id="staff_img" width="170px" height="170px"  alt="Image !!!" src="<?php if (isset($record) && $record->picture != "") echo base_url() . "dbfiles/personnel_photo/" . $record->picture; ?>" />

                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-md-12">
                        <div class="panel widget light-widget panel-bd-top">

                            <div style="padding: 20px 0px 0px;" class="panel-body">
                                <div class="row">
                                    <div class="col-xs-8 col-sm-8 col-md-8">
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('salaryfrom'); ?></label>
                                            <div class="col-sm-4 controls">
                                                <div class="input-group input-border"> 
                                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                    <input id="sal_startdate" name="sal_startdate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]" type="text" placeholder="<?php echo $this->lang->line('from'); ?>">
                                                </div>
                                            </div>

                                            <div class="col-sm-4 controls">
                                                <div class="input-group input-border"> 
                                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                    <input id="sal_enddate" name="sal_enddate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]" type="text" placeholder="<?php echo $this->lang->line('to'); ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-8 col-sm-8 col-md-8">
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('remarks'); ?></label>
                                            <div class="col-sm-8 controls">
                                                <textarea id="remarks" class="width-100 validate[maxSize[128]]" placeholder="<?php echo $this->lang->line('remarks'); ?>"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>       
                            </div>
                        </div>
                    </div>
                </div>



            </div>
            <div id="elementsalaire" class="tab-pane">
                <div class="row">
                    <div class="col-xs-12 col-md-12">
                        <div class="panel widget">
                            <div class="panel-heading vd_bg-red">
                                <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-money"></i></span> <?php echo $this->lang->line('salairenet'); ?> : <span data-value="" id="span_salairenet">0,00</span></h3>
                                <div class="vd_panel-menu">
                                    <div class=" menu entypo-icon" onclick="addElementsalaire(this)" > <i class="icon-plus2"></i> </div>
                                    <div class=" menu entypo-icon smaller-font" data-placement="bottom" data-toggle="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cog"></i> </div>
                                </div>
                                <!-- vd_panel-menu --> 
                            </div>

                            <div class="panel-body table-responsive">
                                <table data-totalRow ="0" class="table table-hover" id="sal_element">
                                    <thead>
                                        <tr>
                                            <th class="ac">
                                                #
                                            </th>
                                            <th>
                                                <?php echo $this->lang->line('description'); ?>
                                            </th>
                                            <th class="ar">
                                                <?php echo $this->lang->line('revenuplus'); ?>
                                            </th>
                                            <th class="ar">
                                                <?php echo $this->lang->line('retenumoin'); ?>
                                            </th>
                                            <th class="ac">
                                                <?php echo $this->lang->line('action'); ?>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>
<koriss id="koriss_elementSalaire" class="hide">
    <option></option>
    <?php $rsElementsalaire->getSelectOption("description", NULL, "type"); ?>
</koriss>
<style>
    #staff_form_salaire .tab-pane{
        min-height: 300px !important;
    }
</style>
<script type="text/javascript">
    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var oTable = $("#sal_element").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
    echo $this->session->userdata('language');
    ;
    ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 25, 50, 100],
            "sPaginationType": "full_numbers", "aoColumns":
                    [
                        null,
                        null,
                        null,
                        null,
                        {"bSortable": false}
                    ]
        });

        $("#sal_listpersonnelle").select2({allowClear: true});
        clear_select2error();

    });

    function clear_field() {
        $("#staff_tel").val("");
        $("#staff_email").val("");
        $("#sal_base").val("");
        $("#staff_img").attr("src", "");
        $("#sal_startdate").val("");
        $("#sal_enddate").val("");
        $("#salaireNet").val("");
        $("#remarks").val("");
    }

    function display_employe_details(me) {
        if ($("#sal_listpersonnelle").length) {
            $("#staff_tel").val($("#sal_listpersonnelle option:selected").attr("data-tel"));
            $("#staff_email").val($("#sal_listpersonnelle option:selected").attr("data-email"));
            $('#staff_img').attr('src', 'dbfiles/personnel_photo/'+$("#sal_listpersonnelle option:selected").attr("data-picture"))
            $("#sal_startdate").val(date_format("firstday")); // to be modfied : default from last salary base on periodicite
            $("#sal_enddate").val(date_format("lastday"));
        } else {
            clear_field();
        }
    }

    function fctcheckperiode() {
        var res = dateCompare($("#sal_startdate").val(), $("#sal_enddate").val());
        if (res == false) {
            return "<?php echo $this->lang->line('periodeinvalide'); ?>";
        }
    }

    function addElementsalaire(me) {
        if (!$("#list_elementSalaire").length) {
            var oTable = $("#sal_element").dataTable();
            oTable.fnAddData([
                '<td><div class="ac width-100">' + ($("#sal_element").attr("data-totalRow") * 1 + 1) + '</div></td>',
                '<td><select class="width-100  validate[required]" onchange = "activateAmount(this)" id="list_elementSalaire">' + $("#koriss_elementSalaire").html() + '</select></td>',
                '<td><input disabled type="text" class="width-100 validate[required, min[0]]" /></td>',
                '<td><input disabled type="text" class="width-100 validate[required,min[0]]" /></td>',
                '<td><div class="ac width-100"><a href="javascript:" onclick="confirmAdding(this)" title ="<?php echo $this->lang->line('add'); ?>" class="btn btn-sm btn-primary"><i class="fa fa-check"></i></a> \n\
                                                            <a href="javascript:" onclick="cancelAdding(this)" title ="<?php echo $this->lang->line('remove'); ?>" class="btn btn-sm btn-warning"><i class="fa fa-times"></i></a> </div>'
            ]);
            $("#list_elementSalaire").select2({allowClear: true});
            //clear_select2error();
        }
    }

    function cancelAdding(me) {
        var oTable = $("#sal_element").DataTable();
        oTable.row($(me).parent().parent().parent())
                .remove()
                .draw();
    }

    function confirmAdding(me) {
        var type = $("#list_elementSalaire option:selected").attr("data-type"),
                a = $("#list_elementSalaire").validationEngine("validate");
        b = (type * 1 > 0) ? $(tr).find("td:eq(2) input[type=text]").validationEngine("validate") : $(tr).find("td:eq(3) input[type=text]").validationEngine("validate");
        if (!a && !b) {
            return 0;
        }
        if ($("#elementSalaire_" + $("#list_elementSalaire").val()).length) {
            notify("<?php echo $this->lang->line('elementsal_dejainsert'); ?>", null, "warning");
            return 0;
        }
        var tr = $(me).parent().parent().parent(),
                amt = 0,
                n = ($("#list_elementSalaire option:selected").attr("data-type") * 1 > 0) ? 2 : 3,
                target = $("#list_elementSalaire").val(),
                targetText = $("#list_elementSalaire option:selected").text(),
                v = $(tr).find("td:eq(" + n + ") input[type=text]").val();

        $(tr).attr("id", "elementSalaire_" + $("#list_elementSalaire").val());
        $(tr).attr("data-target", $("#list_elementSalaire").val());
        $(tr).attr("data-amt", accounting.unformat(v));

        if (type * 1 > 0) {
            amt = $("#span_salairenet").attr("data-value") * 1 + accounting.unformat(v);
            $(tr).find("td:eq(2)").empty().append('<div class="ar width-100">' + accounting.formatNumber(v, 2) + '</div>');
            $(tr).find("td:eq(3)").empty().append('<div class="ar width-100">-</div>');
        } else {
            amt = $("#span_salairenet").attr("data-value") * 1 - accounting.unformat(v);
            $(tr).find("td:eq(3)").empty().append('<div class="ar width-100">' + accounting.formatNumber(v, 2) + '</div>');
            $(tr).find("td:eq(2)").empty().append('<div class="ar width-100">-</div>');
        }

        $(tr).find("td:eq(1)").empty().text(targetText).attr("data-target", target);

        $(tr).find("td:eq(4)").empty().append('<div class="ac width-100"><a data-type="' + type + '" href="javascript:" onclick="removefromlist(this)" title ="<?php echo $this->lang->line('delete'); ?>" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></a></div> ');
        $("#sal_element").attr("data-totalRow", ($("#sal_element").attr("data-totalRow") * 1 + 1));
        calculSalairenet();

    }

    function activateAmount(me) {
        var tr = $(me).parent().parent();
        if ($(me).val() !== "") {
            if ($("#list_elementSalaire option:selected").attr("data-type") * 1 > 0) {
                $(tr).find("td:eq(2) input[type=text]").removeAttr("disabled");
                $(tr).find("td:eq(3) input[type=text]").attr("disabled", "disabled");
            } else {
                $(tr).find("td:eq(2) input[type=text]").attr("disabled", "disabled");
                $(tr).find("td:eq(3) input[type=text]").removeAttr("disabled", "disabled");
            }
        } else {
            $(tr).find("td:eq(2) input").attr("disabled", "disabled");
            $(tr).find("td:eq(3) input").attr("disabled", "disabled");
        }
    }

    function removefromlist(me) {
        var tr = $(me).parent().parent().parent();


        var oTable = $("#sal_element").DataTable();
        oTable.row($(me).parent().parent().parent())
                .remove()
                .draw();
        calculSalairenet();
        reordertable("sal_element");
        $("#sal_element").attr("data-totalRow", ($("#sal_element").attr("data-totalRow") * 1 - 1));
    }

    function confSavenewrecord_staff_salary(me) {
        if ($("#frm_record_new_salary").validationEngine("validate")) {
            confirmbox("savenewSalary()");
        }
    }

    function getElementsalary() {

        var firstime = true, element = '{"rs":[';
        $("#sal_element > tbody > tr").each(function () {
            amt = $(this).attr("data-amt");
            target = $(this).attr("data-target");
            if (typeof (amt) !== "undefined" && target !== "") {
                var str = '';
                if (firstime) {
                    firstime = false;
                    str = ''
                } else {
                    firstime = false;
                    str = ','
                }
                element += str + '{"target_code":"' + target + '","amt":"' + amt + '"}';
            }
        });
        element += ']}';
        if (!firstime) {
            return element;
        } else {
            return false;
        }

    }
    function calculSalairenet() {
        var totalDebit = table_total("sal_element", "2"),
                totalCredit = table_total("sal_element", "3"),
                net = totalDebit - totalCredit;

        $("#span_salairenet").attr("data-value", net);
        $("#span_salairenet").text(accounting.formatNumber(net, 2));
        $("#netSalary").val(accounting.formatNumber(net, 2));
    }

    function savenewSalary() {
        try {
            calculSalairenet();
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/save_employee_newSalary",
                data: {
                    elementSalaire: getElementsalary(),
                    employee: $("#sal_listpersonnelle").val(),
                    dateDebut: $("#sal_startdate").val(),
                    dateFin: $("#sal_enddate").val(),
                    remark: $("#remarks").val(),
                    montantNet: accounting.unformat($("#netSalary").val()),
                    target: "20e43b79d8e1f2c9424239455e3aed01"
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {

                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                        if ($("#empSal_leaveandrefresh").is(":checked")) {
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_emploee_calcul');
                            closepopupform();
                        } else {
                            $("#sal_listpersonnelle").select2("val", "");
                            var oTable = $("#sal_element").DataTable();
                            oTable.clear().draw();
                            clear_field();
                        }

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

</script>