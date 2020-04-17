<div id="prof_form_salaire" data-delete-current-profile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('modifysalary');?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div onclick="closeandrefreshsalaire(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record_new_salary" role="form" action="#" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#prof_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#elementsalaire"><?php echo $this->lang->line('elementsalaire'); ?></a></li>
        </ul>


        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="prof_general_info" class="tab-pane active"> 
                <input type="hidden" name="recordID" id="recordID" value="<?php if (isset($record)) echo $record->id; ?>" />
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("enseignant"); ?></label>
                            <div class="col-sm-7 controls">
                                <input disabled placeholder="<?php echo $this->lang->line('tel'); ?>" value="<?php echo $rsSalaire->nompren; ?>" name="prof_tel" type="text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-sm-7 controls">
                                <input disabled id="prof_tel" value="<?php echo $rsSalaire->tel; ?>" placeholder="<?php echo $this->lang->line('tel'); ?>" name="prof_tel" type="text">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                            <div class="col-sm-7 controls">
                                <input disabled id="prof_email" value="<?php echo $rsSalaire->email; ?>" name="prof_email" type="text" placeholder="example@gmail.com">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('salairenet'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="edit_netSalary" value="<?php echo gl_format_number($rsSalaire->montantNet); ?>"  disabled name="netSalary" type="text" placeholder="0,00">
                            </div>
                        </div>

                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:">
                                <div id="prof_imgpreviewcontenair" data-imgFolder = "" style="width: 175px; height: 175px; margin: 0; overflow: hidden;" class="thumbnail">

                                    <img  id="prof_img" width="170px" height="170px"  alt="Image !!!" src="<?php echo base_url() . "public/db_pictures/enseignant_profile/" . $rsSalaire->picture; ?>" />

                                </div>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-xs-12 col-md-12">
                        <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-top">
                            <div style="padding: 20px 0px 0px;" class="panel-body">
                                <div class="row">
                                    <div class="col-xs-8 col-sm-8 col-md-8">
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('remarks'); ?></label>
                                            <div class="col-sm-8 controls">
                                                <textarea style="height: 125px;" id="remarks" class="width-100 validate[maxSize[128]]" placeholder="<?php echo $this->lang->line('remarks'); ?>"><?php echo $rsSalaire->remark; ?></textarea>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-xs-4 col-sm-4 col-md-4">
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('salaryfrom'); ?></label>
                                            <div class="col-sm-8 controls">
                                                <div class="input-group input-border"> 
                                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                    <input id="sal_startdate" value="<?php echo gl_format_date($rsSalaire->dateDebut); ?>" name="sal_startdate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]" type="text" placeholder="<?php echo $this->lang->line('from'); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('periode_to'); ?></label>
                                            <div class="col-sm-8 controls">
                                                <div class="input-group input-border"> 
                                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                    <input id="sal_enddate" value="<?php echo gl_format_date($rsSalaire->dateFin); ?>" name="sal_enddate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]" type="text" placeholder="<?php echo $this->lang->line('to'); ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>    
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group  fr">
                                            <div class="col-sm-12 col-sm-12 controls">
                                                <button type="button" onclick="confSave_edit_record_prof_salary(this)" class="btn btn-primary btn-sm"><?php echo $this->lang->line('saveontop'); ?></button>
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
                                <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-money"></i></span> <?php echo $this->lang->line('salairenet'); ?> : <span data-value="" id="span_salairenet_edit"><?php echo gl_format_number($rsSalaire->montantNet); ?></span></h3>
                                <div class="vd_panel-menu">
                                    <div class=" menu entypo-icon" onclick="addElementsalaire(this)" > <i class="icon-plus2"></i> </div>
                                    <div class=" menu entypo-icon smaller-font" data-placement="bottom" data-toggle="tooltip" data-original-title="Refresh" data-action="refresh"> <i class="icon-cog"></i> </div>
                                </div>
                                <!-- vd_panel-menu --> 

                            </div>

                            <div class="panel-body table-responsive">
                                <table  class="table table-hover" id="editsal_element">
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
                                        <?php
                                        $i = 0;
                                        if ($rsSalaire_element) {
                                            foreach ($rsSalaire_element as $row) {
                                                ?>
                                                <tr id="elementSalaire_<?php echo $row->idElement; ?>">
                                                    <td class="ac"><?php echo ++$i; ?></td>
                                                    <td><?php echo $row->description; ?></td>
                                                    <td class="ar"><?php echo ($row->type > 0) ? gl_format_number($row->montant) : "-"; ?></td>
                                                    <td class="ar"><?php echo ($row->type < 0) ? gl_format_number($row->montant) : "-"; ?></td>
                                                    <td class="ac">
                                                        <button type="button" class='btn btn-xs btn-primary' 
                                                                title="<?php echo $this->lang->line('edit'); ?>" 
                                                                data-target ="<?php echo $row->idSalaire . $row->idElement; ?>"
                                                                data-targetElement="<?php echo $row->idElement; ?>"
                                                                data-targetSalaire="<?php echo $row->idSalaire; ?>"
                                                                id="edi_el_sal_<?php echo $row->idSalaire . $row->idElement; ?>"
                                                                onclick='editsalary_element(this)'> 
                                                            <i class='fa fa-pencil'></i> 
                                                        </button>

                                                        <button type="button" title="<?php echo $this->lang->line('delete'); ?>"
                                                                data-target ="<?php echo $row->idSalaire . $row->idElement; ?>"
                                                                data-type ="<?php echo $row->type; ?>"
                                                                data-targetElement="<?php echo $row->idElement; ?>"
                                                                data-targetSalaire="<?php echo $row->idSalaire; ?>"
                                                                class='btn btn-xs btn-danger' 
                                                                id="del_el_sal_<?php echo $row->idSalaire . $row->idElement; ?>"
                                                                onclick='conf_del_prof_salary_element(this)'> 
                                                            <i class='fa fa-trash-o'></i> 
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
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
<koriss data-totalRow ="<?php echo $i; ?>" id="koriss_elementSalaire" class="hide">
    <option></option>
    <?php $rsElementsalaire->getSelectOption("description", NULL, "type"); ?>
</koriss>
<style>
    #prof_form_salaire .tab-pane{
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

        var oTable = $("#editsal_element").dataTable({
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
        $("#prof_tel").val("");
        $("#prof_email").val("");
        $("#sal_base").val("");
        $("#prof_img").attr("src", "");
        $("#sal_startdate").val("");
        $("#sal_enddate").val("");
        $("#salaireNet").val("");
        $("#remarks").val("");
    }

    function display_employe_details(me) {
        if ($("#sal_listpersonnelle").length) {
            $("#prof_tel").val($("#sal_listpersonnelle option:selected").attr("data-tel"));
            $("#prof_email").val($("#sal_listpersonnelle option:selected").attr("data-email"));
            $("#sal_base").val($("#sal_listpersonnelle option:selected").attr("data-salaireBase"));
            ajax_img_loader($("#sal_listpersonnelle option:selected").attr("data-picture"), "<?php echo md5("employee_profile") ?>", "#prof_img");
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
        if (!$("#list_elementSalaire_edit").length) {
            var oTable = $("#editsal_element").dataTable();
            oTable.fnAddData([
                '<td><div class="ac width-100">' + ($("#koriss_elementSalaire").attr("data-totalRow") * 1 + 1) + '</div></td>',
                '<td><select class="width-100  validate[required]" onchange = "activateAmount(this)" id="list_elementSalaire_edit">' + $("#koriss_elementSalaire").html() + '</select></td>',
                '<td><input disabled type="text" class="width-100 validate[required, min[0]]" /></td>',
                '<td><input disabled type="text" class="width-100 validate[required,min[0]]" /></td>',
                '<td><button id="adding_new_sal_el_save" type="button" onclick="prof_confirm_saving_new_row(this)" title ="<?php echo $this->lang->line('add'); ?>" class="btn btn-xs btn-primary"><i class="fa fa-save"></i></button> \n\
                                                            <button type="button" id="adding_new_sal_el_cancel" onclick="cancelAdding_new_row(this)" title ="<?php echo $this->lang->line('remove'); ?>" class="btn btn-xs btn-warning"><i class="fa fa-times"></i></button>'
            ]);
            $("#list_elementSalaire_edit").select2({allowClear: true});
            $($($("#adding_new_sal_el_save")).parent().parent()).find("td:eq(4)").attr("style", "text-align:center;");
            //clear_select2error();
        }
    }

    function cancelAdding_new_row(me) {
        var oTable = $("#editsal_element").DataTable();
        oTable.row($(me).parent().parent().parent())
                .remove()
                .draw();
    }

    function prof_confirm_saving_new_row(me) {
        confirmbox("ajax_prof_saving_new_row()");
    }

    function ajax_prof_saving_new_row() {

        var me = $("#adding_new_sal_el_save"),
                type = $("#list_elementSalaire_edit option:selected").attr("data-type"),
                a = $("#list_elementSalaire_edit").validationEngine("validate");
        b = (type * 1 > 0) ? $(tr).find("td:eq(2) input[type=text]").validationEngine("validate") : $(tr).find("td:eq(3) input[type=text]").validationEngine("validate");
        if (!a && !b) {
            return 0;
        }
        if ($("#elementSalaire_" + $("#list_elementSalaire_edit").val()).length) {
            notify("<?php echo $this->lang->line('elementsal_dejainsert'); ?>", null, "warning");
            return 0;
        }
        var tr = $(me).parent().parent(), amt = 0,
                n = ($("#list_elementSalaire_edit option:selected").attr("data-type") * 1 > 0) ? 2 : 3,
                target = "<?php echo $rsSalaire->target; ?>" + $("#list_elementSalaire_edit").val(),
                targetText = $("#list_elementSalaire_edit option:selected").text(),
                montant = accounting.unformat($(tr).find("td:eq(" + n + ") input[type=text]").val()),
                montantNet = accounting.unformat($("#edit_netSalary").val());


        if (type * 1 > 0) {
            montantNet += montant;
        } else {
            montantNet -= montant;
        }
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/salaire_enseignant_calcul_element_save",
                data: {
                    montantNet: montantNet,
                    targetElement: $("#list_elementSalaire_edit").val(),
                    targetSalaire: "<?php echo $rsSalaire->target; ?>",
                    montant: montant
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                        $(tr).attr("id", "elementSalaire_" + $("#list_elementSalaire_edit").val());
                        var v = $("#list_elementSalaire_edit option:selected").text();
                        var type = $("#list_elementSalaire_edit option:selected").attr("data-type");
                        $(tr).find("td:eq(1)").empty().text(v);

                        if (type * 1 > 0) {
                            var v = accounting.formatNumber(montant, 2);
                            $(tr).find("td:eq(2)").empty().text(v).attr("style", "text-align:right;");
                            $(tr).find("td:eq(3)").empty().append('-').attr("style", "text-align:right;");
                        } else {
                            var v = accounting.formatNumber(montant, 2);
                            $(tr).find("td:eq(3)").empty().text(v).attr("style", "text-align:right;");
                            $(tr).find("td:eq(2)").empty().append('-').attr("style", "text-align:right;");
                        }

                        var me = $("#adding_new_sal_el_cancel");

                        $(me).attr("title", "<?php echo $this->lang->line("delete"); ?>");
                        $(me).find("i").attr("class", "fa fa-trash-o");
                        $(me).attr("class", "btn btn-xs btn-danger");
                        $(me).attr("onclick", "conf_del_prof_salary_element(this)");
                        $(me).attr("id", "edi_el_sal_" + target);


                        var edit = $("#adding_new_sal_el_save");

                        $(edit).attr("onclick", "editsalary_element(this)");
                        $(edit).find("i").attr("class", "fa fa-pencil");
                        $(edit).attr("title", "<?php echo $this->lang->line("edit"); ?>");
                        $(edit).attr("id", "edi_el_sal_" + target);

                        $("#span_salairenet_edit").text(accounting.formatNumber(montantNet, 2));
                        $("#edit_netSalary").val(accounting.formatNumber(montantNet, 2));

                        $("#koriss_elementSalaire").attr("data-totalRow", $("#koriss_elementSalaire").attr("data-totalRow") * 1 + 1);

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function activateAmount(me) {
        var tr = $(me).parent().parent();
        if ($(me).val() !== "") {
            if ($("#list_elementSalaire_edit option:selected").attr("data-type") * 1 > 0) {
                $(tr).find("td:eq(2) input[type=text]").val("").removeAttr("disabled");
                $(tr).find("td:eq(3) input[type=text]").val("").attr("disabled", "disabled");
            } else {
                $(tr).find("td:eq(2) input[type=text]").val("").attr("disabled", "disabled");
                $(tr).find("td:eq(3) input[type=text]").val("").removeAttr("disabled", "disabled");
            }
        } else {
            $(tr).find("td:eq(2) input").val("").attr("disabled", "disabled");
            $(tr).find("td:eq(3) input").val("").attr("disabled", "disabled");
        }
    }

    function removefromlist(me) {
        var amt = 0, currentAmt = accounting.unformat($("#edit_netSalary").val());
        var tr = $(me).parent().parent().parent();

        if ($(me).attr("data-type") * 1 > 0) {
            amt = accounting.unformat($(tr).find("td:eq(2)").text());

        } else {
            amt = -1 * accounting.unformat($(tr).find("td:eq(3)").text());
        }
        currentAmt = currentAmt + amt;
        $("#span_salairenet_edit").attr("data-value", currentAmt);
        $("#span_salairenet_edit").text(accounting.formatNumber(currentAmt, 2));
        $("#edit_netSalary").val(accounting.formatNumber(currentAmt, 2));

        var oTable = $("#editsal_element").DataTable();
        oTable.row($(me).parent().parent().parent())
                .remove()
                .draw();
        reordertable("editsal_element");
        $("#editsal_element").attr("data-totalRow", ($("#editsal_element").attr("data-totalRow") * 1 - 1));
    }


    function edit_calculSalairenet() {
        var totalDebit = table_total("editsal_element", "2"),
                totalCredit = table_total("editsal_element", "3"),
                net = totalDebit - totalCredit;

        $("#span_salairenet_edit").attr("data-value", net);
        $("#span_salairenet_edit").text(accounting.formatNumber(net, 2));
        $("#edit_netSalary").val(accounting.formatNumber(net, 2));

    }

    function prof_updateSalaireElement_value(me) {
        confirmbox("ajax_prof_updateSalaireElement_value('" + $(me).attr("data-target") + "')");
    }

    function ajax_prof_updateSalaireElement_value(mytarget) {
        try {
            var tr = $($("#edi_el_sal_" + mytarget)).parent().parent();
            var montantInput = ($("#list_elementSalaire_edit option:selected").attr("data-type") * 1 > 0) ? $(tr).find("td:eq(2) input[type=text]") : $(tr).find("td:eq(3) input[type=text]");
            montantNet = accounting.unformat($("#edit_netSalary").val()) - ($("#list_elementSalaire_edit option:selected").attr("data-type") * accounting.unformat($(montantInput).attr("data-previewvalue"))) + ($("#list_elementSalaire_edit option:selected").attr("data-type") * accounting.unformat($(montantInput).val()));
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/salaire_enseignant_calcul_element_update",
                data: {
                    montantNet: montantNet,
                    targetElement: $("#list_elementSalaire_edit").val(),
                    targetSalaire: $("#edi_el_sal_" + mytarget).attr("data-targetSalaire"),
                    montant: accounting.unformat($(montantInput).val())
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        var v = $("#list_elementSalaire_edit option:selected").text();
                        var type = $("#list_elementSalaire_edit option:selected").attr("data-type");
                        $(tr).find("td:eq(1)").empty().text(v);

                        if ($("#list_elementSalaire_edit").val() !== "") {
                            if (type * 1 > 0) {
                                var v = accounting.formatNumber($(tr).find("td:eq(2) input[type=text]").val(), 2);

                                $(tr).find("td:eq(2)").empty().text(v);
                                $(tr).find("td:eq(3)").empty().append('-')
                            } else {
                                var v = accounting.formatNumber($(tr).find("td:eq(3) input[type=text]").val(), 2);
                                $(tr).find("td:eq(3)").empty().text(v);
                                $(tr).find("td:eq(2)").empty().append('-');
                            }
                        } else {
                            var v = $(tr).find("td:eq(2)").text();
                            $(tr).find("td:eq(2)").empty().append('<input data-previewvalue="' + v + '" type="text" class="width-100 validate[required, min[0]]" />');
                            v = $(tr).find("td:eq(3)").text();
                            $(tr).find("td:eq(3)").empty().append('<input data-previewvalue="' + v + '" type="text" class="width-100 validate[required, min[0]]" />');
                        }

                        var me = $("#del_el_sal_" + mytarget);

                        $(me).attr("title", "<?php echo $this->lang->line("delete"); ?>");
                        $(me).find("i").attr("class", "fa fa-trash-o");
                        $(me).attr("onclick", "conf_del_prof_salary_element(this)");

                        var edit = "#edi_el_sal_" + $(me).attr("data-target");

                        $(edit).attr("onclick", "editsalary_element(this)");
                        $(edit).find("i").attr("class", "fa fa-pencil");
                        $(edit).attr("title", "<?php echo $this->lang->line("edit"); ?>");

                        $("#span_salairenet_edit").text(accounting.formatNumber(montantNet, 2));
                        $("#edit_netSalary").val(accounting.formatNumber(montantNet, 2));

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function editsalary_element(me) {
        if (!$("#list_elementSalaire_edit").length) {
            var tr = $(me).parent().parent();

            var v = $(tr).find("td:eq(1)").text();
            $(tr).find("td:eq(1)").empty().append('<select disabled data-previewvalue = "' + v + '" class="width-100  validate[required]" onchange = "activateAmount(this)" id="list_elementSalaire_edit">' + $("#koriss_elementSalaire").html() + '</select>');
            $("#list_elementSalaire_edit").val($(me).attr("data-targetElement"));
            $("#list_elementSalaire_edit").select2();

            if ($("#list_elementSalaire_edit").val() !== "") {
                if ($("#list_elementSalaire_edit option:selected").attr("data-type") * 1 > 0) {
                    var v = $(tr).find("td:eq(2)").text();
                    $(tr).find("td:eq(2)").empty().append('<input value="' + v + '" data-previewvalue="' + v + '" type="text" class="width-100 validate[required, min[0]]" />');
                    $(tr).find("td:eq(3)").empty().append('<input disabled data-previewvalue="-" type="text" class="width-100 validate[required, min[0]]" />');
                } else {
                    var v = $(tr).find("td:eq(3)").text();
                    $(tr).find("td:eq(3)").empty().append('<input value="' + v + '" data-previewvalue="' + v + '" type="text" class="width-100 validate[required, min[0]]" />');
                    $(tr).find("td:eq(2)").empty().append('<input disabled data-previewvalue="-" type="text" class="width-100 validate[required, min[0]]" />');
                }
            } else {
                var v = $(tr).find("td:eq(2)").text();
                $(tr).find("td:eq(2)").empty().append('<input data-previewvalue="' + v + '" type="text" class="width-100 validate[required, min[0]]" />');
                v = $(tr).find("td:eq(3)").text();
                $(tr).find("td:eq(3)").empty().append('<input data-previewvalue="' + v + '" type="text" class="width-100 validate[required, min[0]]" />');
            }


            $(me).attr("title", "<?php echo $this->lang->line("save"); ?>");
            $(me).find("i").attr("class", "fa fa-save");
            $(me).attr("onclick", "prof_updateSalaireElement_value(this)");

            var canceller = "#del_el_sal_" + $(me).attr("data-target");

            $(canceller).attr("onclick", "cancelSalaireElement_value(this)");
            $(canceller).find("i").attr("class", "fa fa-times");
            $(canceller).attr("title", "<?php echo $this->lang->line("cancel"); ?>");
        }
    }

    function cancelSalaireElement_value(me) {
        var tr = $(me).parent().parent();
        var v = $("#list_elementSalaire_edit").attr("data-previewvalue");
        $(tr).find("td:eq(1)").empty().text(v);
        v = $(tr).find("td:eq(2) input[type=text]").attr("data-previewvalue");
        $(tr).find("td:eq(2)").empty().text(v);
        v = v = $(tr).find("td:eq(3) input[type=text]").attr("data-previewvalue");
        $(tr).find("td:eq(3)").empty().text(v);

        $(me).attr("title", "<?php echo $this->lang->line("delete"); ?>");
        $(me).find("i").attr("class", "fa fa-trash-o");
        $(me).attr("onclick", "conf_del_prof_salary_element(this)");

        var edit = "#edi_el_sal_" + $(me).attr("data-target");

        $(edit).attr("onclick", "editsalary_element(this)");
        $(edit).find("i").attr("class", "fa fa-pencil");
        $(edit).attr("title", "<?php echo $this->lang->line("edit"); ?>");
    }

    function conf_del_prof_salary_element(me) {
        confirmbox("del_prof_salary_element(" + $(me).attr("data-target") + ")");
    }

    function del_prof_salary_element(mytarget) {
        try {
            var tr = $($("#del_el_sal_" + mytarget)).parent().parent();
            var currentvalue = ($("#del_el_sal_" + mytarget).attr("data-type") * 1 > 0) ? accounting.unformat($(tr).find("td:eq(2)").text()) : -1 * accounting.unformat($(tr).find("td:eq(3)").text());

            var montantNet = accounting.unformat($("#edit_netSalary").val()) - currentvalue;
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/salaire_enseignant_calcul_element_delete",
                data: {
                    montantNet: montantNet,
                    targetElement: $("#del_el_sal_" + mytarget).attr("data-targetElement"),
                    targetSalaire: $("#del_el_sal_" + mytarget).attr("data-targetSalaire")
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        $("#span_salairenet_edit").text(accounting.formatNumber(montantNet, 2));
                        $("#edit_netSalary").val(accounting.formatNumber(montantNet, 2));

                        var oTable = $("#editsal_element").DataTable();
                        oTable.row(tr)
                                .remove()
                                .draw();
                        reordertable("editsal_element");
                        $("#koriss_elementSalaire").attr("data-totalRow", ($("#koriss_elementSalaire").attr("data-totalRow") * 1 - 1));
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function closeandrefreshsalaire(me) {
        if ($("#empedit_Sal_leaveandrefresh").is(":checked")) {
            ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_emploee_calcul');
        }
        closepopupform();
    }

    function confSave_edit_record_prof_salary(me) {
        if ($("#frm_record_new_salary").validationEngine("validate")) {
            confirmbox("save_edit_record_prof_salary()");
        }
    }

    function save_edit_record_prof_salary() {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/salaire_enseignant_calcul_update",
                data: {
                    dateDebut: $("#sal_startdate").val(),
                    dateFin: $("#sal_enddate").val(),
                    remark: $("#remarks").val(),
                    target: "<?php echo $rsSalaire->target; ?>"
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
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