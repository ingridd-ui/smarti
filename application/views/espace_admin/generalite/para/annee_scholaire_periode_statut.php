<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/wysiwyg.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/bwysiwyg.js"></script>
<link href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/css/wysiwyg.css" rel="stylesheet" type="text/css">
<style>

    #tab31, #tab32{
        height:270px;
        overflow-y: auto;
    }

    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

</style>
<div class="row">
    <div class="col-md-12">
        <div class="panel widget">
            <div class="panel-heading vd_bg-grey">
                <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('anneescholaire'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon forbiden"  onclick="" > <i class="fa fa-gear"></i> </div>
                    <div onclick="" data-redirect-link="<?php echo base_url(); ?>generalite/home" data-window-type="popup" data-title="<?php echo $this->lang->line('anneescholaire'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                    <div  data-redirect-link="<?php echo base_url(); ?>generalite/home" onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div class="panel-body-list">
                <form role="form" action="#" data-currentStep="1" targetcode="<?php echo $id; ?>" id="formnewAnnee" class="form-horizontal">
                    <div  class="form-wizard condensed">
                        <div style="padding-top:0;" class="tab-content no-bd">
                            <div id="t2" class="tab-pane active">
                                <div style=" height: 500px; overflow-y: auto;" class="width-100">
                                    <div style="margin-top:10px;" class="panel panel-info">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Planification des semestres</h3>
                                        </div>
                                        <table id="listPeriode" role-deleting-ref="" class="table table-hover table-scrollable">
                                            <thead>
                                                <tr>
                                                    <th class="ac" style="width:10%">#</th>
                                                    <th style="width:15%"><?php echo $this->lang->line('niveau'); ?></th>
                                                    <th style="width:25%"><?php echo $this->lang->line('description'); ?></th>
                                                    <th><?php echo $this->lang->line('startdate'); ?></th>
                                                    <th><?php echo $this->lang->line('enddate'); ?></th>
                                                    <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr id="newperiodeLine" style="display:none;">
                                                    <td class="ac"><input class="ac" id="rowNoPeriode" value="1" name="rowNo" type="text" disabled /></td>
                                                    <td>
                                                        <select id="annee_periode" name="annee_periode" placeholder="<?php echo $this->lang->line("periode"); ?>" class="validate[required] width-100">
                                                            <option></option>
                                                            <?php $rsperiode->getSelectOption("description"); ?>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <div class="input-group input-border"> 
                                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                            <input id="pstartdate" name="pstartdate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]" type="text" placeholder="dd/mm/yyyy">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="input-group input-border"> 
                                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                            <input id="penddate" name="penddate" class="datepicker no-bd validate[required, funcCall[fctcheckperiode]]]" type="text" placeholder="dd/mm/yyyy">
                                                        </div>
                                                    </td>
                                                    <td class="ac">
                                                        <a onclick="cancelAddPeriode()"class="btn btn-warning btn-sm"><i class='fa fa-times-circle'></i></a>
                                                        &nbsp;<a id="btn_validate" onclick="addPeriode()" class="btn btn-primary btn-sm"><i class='fa fa-check'></i></a></td>
                                                </tr>
                                                <?php
                                                $i = 0;
                                                if ($periode) {
                                                    foreach ($periode as $row) {
                                                        ?>
                                                        <tr class="<?php echo ($row->status == "1") ? "success" : "" ?>">
                                                            <td class="ac"><?php echo ++$i; ?></td>
                                                            <td><?php echo $row->niveau; ?></td>
                                                            <td><?php echo $row->description; ?></td>
                                                            <td><?php echo date("d/m/Y", strtotime($row->datedebut)) ?></td>
                                                            <td><?php echo date("d/m/Y", strtotime($row->datefin)) ?></td>
                                                            <td class="ac">
                                                                <?php if ($row->status == 1) { ?>
                                                                    <button type="button" title="<?php echo $this->lang->line('desactivate'); ?>" class="btn btn-danger btn-sm"  data-niveau ="<?php echo $row->idNiveau; ?>" data-id ="<?php echo $row->id; ?>" data-statut = "3" id="activate_period_<?php echo $row->id; ?>" onclick="conf_change_status(this)"><i class="fa fa-lock "></i></button>
                                                                <?php } else { ?>
                                                                    <button type="button" title="<?php echo $this->lang->line('activate'); ?>" class="btn btn-success btn-sm"  data-niveau ="<?php echo $row->idNiveau; ?>" data-id ="<?php echo $row->id; ?>" data-statut = "1" id="desactivate_period_<?php echo $row->id; ?>" onclick="conf_change_status(this)"><i class="fa fa-unlock "></i></button>
                                                                    <?php } ?>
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
                </form>
            </div>
        </div>
        <!-- Panel Widget --> 
    </div>
    <!-- col-md-12 --> 
</div>
<script type="text/javascript">
    var td_btn = "";
    $(document).ready(function () {
        $("#budgetCateg ,#annee_periode").select2();

        clear_select2error();


        $('#note').wysihtml5();

        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });


    function move_to(rowIndex) {
        if (rowIndex < 1) {
            rowIndex = 1;
        }

        if (rowIndex > 5) {
            rowIndex = 1;
            confSavenewrecord();
            return 0;
        }
        if (rowIndex * 1 == 5) {
            $("#btnNext").text("<?php echo $this->lang->line('finish'); ?>");
            //  $("#btnNext").attr("onclick","confSavenewrecord()");
        } else {
            $("#btnNext").text("<?php echo $this->lang->line('next'); ?>");
            // $("#btnNext").attr("onclick","move_to($('#formnewAnnee').attr('data-currentStep')+1)");
        }



        var curr = $("#formnewAnnee").attr("data-currentStep");
        $("#h" + curr).removeClass("active");
        $("#t" + curr).removeClass("active");

        $("#h" + rowIndex).addClass("active");
        $("#t" + rowIndex).addClass("active");

        $("#formnewAnnee").attr("data-currentStep", rowIndex);

    }

    function activateamount() {
        var type = $("#budgetCateg option:selected").attr("data-type");
        if (type > 0) {
            $("#budgetIncome").removeAttr("disabled");
            $("#budgetExpense").attr("disabled", "disabled");
            $("#budgetIncome").val("");
            $("#budgetExpense").val("-");
        } else {

            $("#budgetExpense").removeAttr("disabled");
            $("#budgetIncome").attr("disabled", "disabled");
            $("#budgetExpense").val("");
            $("#budgetIncome").val("-");
        }
    }

    function addPeriode() {
        var v1 = $("#periodeDescription").validationEngine("validate");
        var v2 = $("#pstartdate").validationEngine("validate");
        var v3 = $("#penddate").validationEngine("validate");
        if (v1 && v2 && v3) {
            confirmbox("ajax_add_new_periode()");
        }
    }

    function ajax_add_new_periode() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                startdate: $("#pstartdate").val(),
                enddate: $("#penddate").val(),
                periode: $("#annee_periode").val(),
                targetyear: $("#formnewAnnee").attr("targetcode")
            },
            url: "<?php echo base_url() . 'generalite/add_new_single_periode'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    if ($.trim(result.status) == "success") {
                        var btndelete = "<a data-isdeletable='" + $.trim(result.targetcode) + "' title='<?php echo $this->lang->line("edit"); ?>' class='btn btn-warning btn-sm' data-targetcode='" + $.trim(result.targetcode) + "' onclick='edit_periode(this)'><i class='fa fa-pencil'></i></a>\n\
                                    &nbsp;<a title='<?php echo $this->lang->line('delete'); ?>' class='btn btn-danger btn-sm' data-targetcode ='" + $.trim(result.targetcode) + "' id='delperiod_" + $.trim(result.targetcode) + "' onclick='conf_deleteperiode(this)'><i class='fa fa-times-circle'></i></a>";

                        $("#listPeriode").append("<tr><td style='width:10%' class='ac'>" + $("#rowNoPeriode").val() + "</td>\n\
                                                    <td style='width:35%'>" + $('#annee_periode option:selected').text() + "</td>  \n\
                                                    <td style='width:20%'>" + $("#pstartdate").val() + "</td>  \n\
                                                    <td style='width:20%'>" + $("#penddate").val() + "</td><td> " + btndelete + "</td>\n\
                                                     </tr>");
                        $("#rowNoPeriode").val($("#rowNoPeriode").val() * 1 + 1);
                        $("#periodeDescription").val("");
                        $("#pstartdate").val("");
                        $("#penddate").val("");
                        $("#currentnbreperiode").val($("#currentnbreperiode").val() * 1 + 1);

                        $("#newperiodeLine").attr("style", "display:none");
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }

            }
        });
    }

    function checkIfperiodeAlreadyInsert() {
        if ($("#listPeriode tr > td:contains(" + $("#periodeDescription").val() + ")").length) {
            return "<?php echo $this->lang->line('readyinsert'); ?>";
        }
    }

    function edit_checkIfperiodeAlreadyInsert() {
        if ($("#listPeriode tr > td:contains(" + $("#edit_p_description").val() + ")").length) {
            return "<?php echo $this->lang->line('readyinsert'); ?>";
        }
    }

    function checkIfbudgetAlreadyInsert() {
        if ($('#budget_row_' + $("#budgetCateg").val()).length) {
            return "<?php echo $this->lang->line('readyinsert'); ?>";
        }
    }

    function edit_checkIfbudgetAlreadyInsert() {
        if ($('#budget_row_' + $("#edi_budgetCateg").val()).length) {
            return "<?php echo $this->lang->line('readyinsert'); ?>";
        }
    }



    function addBuget() {
        var v1 = $("#budgetCateg").validationEngine("validate");
        var v2 = $("#budgetIncome").validationEngine("validate");
        var v3 = $("#budgetExpense").validationEngine("validate");

        if (v1 && v2 && v3) {
            confirmbox("ajax_savesinglebudget()");
        }
    }

    function ajax_savesinglebudget() {
        wait();
        var amtR = $("#budgetIncome").val();
        var amtD = $("#budgetExpense").val();
        var amt = ($.trim(amtR) == "-") ? accounting.unformat(amtD) : accounting.unformat(amtR);
        $.ajax({
            type: "POST",
            data: {
                categoryId: $("#budgetCateg").val(),
                amount: amt,
                targetyear: $("#formnewAnnee").attr("targetcode")
            },
            url: "<?php echo base_url() . 'generalite/savenew_singlebudget'; ?>",
            success: function (data) {
                unwait();
                re = result.status;
                if ($.trim(result.status) == "success") {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                    var btn = '<a onclick="edit_budget_row(this)" data-targetcode="' + result.targetcode + '" data-category="' + $("#budgetCateg").val() + '" id="budget_row_' + $("#budgetCateg").val() + '" class="btn btn-warning btn-sm" title="Editer"><i class="fa fa-pencil "></i></a>' +
                            '&nbsp;<a onclick="conf_delete_budget(this)" data-targetcode="' + result.targetcode + '"  class="btn btn-danger btn-sm" title="Supprimer"><i class="fa fa-times-circle "></i></a>';

                    var income = $("#budgetIncome").val();
                    if (income !== "-") {
                        income = accounting.formatNumber($("#budgetIncome").val(), 2);
                    }

                    var ex = $("#budgetExpense").val();
                    if (ex !== "-") {
                        ex = accounting.formatNumber($("#budgetExpense").val(), 2);
                    }


                    $("#budgetlist").append("<tr><td class='ac'>" + $("#rowNoBudget").val() + "</td>\n\
                                      <td>" + $("#budgetCateg option:selected").text() + "</td>  \n\
                                      <td>" + income + "</td>  \n\
                                      <td>" + ex + "</td>  \n\
                                      <td class='ac'>" + btn + "</td>\n\
                                </tr>");
                    canceladdbudget();
                    $("#currentnbrebudget").val($("#currentnbrebudget").val() * 1 + 1);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                }

            }
        });


    }

    function displayNewperiodeLine() {
        if (!$("#_edit_row").length) {
            var n1 = $("#currentnbreperiode").val() * 1;
            var n2 = $("#nbrePeriode").val() * 1;
            if (n1 < n2) {
                $("#newperiodeLine").attr("style", "");
                $("#rowNoPeriode").val($("#currentnbreperiode").val() * 1 + 1);
            } else {
                notify("<?php echo $this->lang->line('periodeLimited'); ?>", null, "warning");
            }
        } else {
            notify("<?php echo $this->lang->line('jseditnotallowed'); ?>", null, "warning");
        }
    }
    function displayNewbudgetLine() {
        if (!$("#_edit_row").length) {
            $("#newbudgetLine").attr("style", "");
            $("#rowNoBudget").val($("#currentnbrebudget").val() * 1 + 1);
        } else {
            notify("<?php echo $this->lang->line('jseditnotallowed'); ?>", null, "warning");
        }
    }


    function cancelAddPeriode() {
        $("#newperiodeLine").attr("style", "display:none");
    }

    function canceladdbudget() {
        $("#newbudgetLine").attr("style", "display:none");
    }

    function fctcheckanuelleperiiode() {
        var res = dateCompare($("#startdate").val(), $("#enddate").val());
        if (res == false) {
            return "<?php echo $this->lang->line('periodeinvalide'); ?>";
        }
    }

    function fctcheckperiode() {
        var res = dateCompare($("#pstartdate").val(), $("#penddate").val());
        if (res == false) {
            return "<?php echo $this->lang->line('periodeinvalide'); ?>";
        }
    }

    function edit_fctcheckperiode() {
        var res = dateCompare($("#edit_p_date_debut").val(), $("#edit_p_date_fin").val());
        if (res == false) {
            return "<?php echo $this->lang->line('periodeinvalide'); ?>";
        }
    }


    function removebudgetrow(me) {
        $(me).parent().parent().remove();
        reordertable("budgetlist", 1);
        $("#rowNoBudget").val($("#rowNoBudget").val() * 1 - 1);
    }

    function savegeneral() {
        var v1 = $("#startdate").validationEngine("validate");
        var v2 = $("#enddate").validationEngine("validate");
        var v3 = $("#nbrePeriode").validationEngine("validate");
        if (v1 && v2 && v3) {
            confirmbox("ajax_updgeneral()");
        }
    }

    function ajax_updgeneral() {
        $.ajax({
            type: "POST",
            data: {
                libelle: $("#libelle").val(),
                startdate: $("#startdate").val(),
                enddate: $("#enddate").val(),
                nbrePeriode: $("#nbrePeriode").val(),
                targetcode: $("#formnewAnnee").attr("targetcode")
            },
            url: "<?php echo base_url() . 'generalite/update_year_general'; ?>",
            success: function (data) {
                result = isjson(data);
                if ($.trim(result.status) == "success") {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    ajaxview('<?php echo base_url() ?>generalite/annee_scholaire_liste');
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                }

            }
        });
    }

    function ajax_validatestartdate() {
        var re = "";
        if ($("#startdate").attr("data-currentyearenddate") == "") {

            //  get current year end date to verify if starting date of this year is > curent year end date
            $.ajax({
                type: "POST",
                async: false,
                url: "<?php echo base_url() . 'generalite/getcurrentyearendingdate'; ?>",
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        re = result.status;
                        if ($.trim(result.status) == "success") {
                            var df = result.enddate;
                            $("#startdate").attr("data-currentyearenddate", df);
                            if (dateCompare(df, $("#startdate").val(), true)) {
                                re = "true";
                            } else {
                                re = "false"
                            }
                        }
                    } else {
                        $("#startdate").val("");
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } else {
            if (dateCompare($("#startdate").attr("data-currentyearenddate"), $("#startdate").val(), true)) {
                re = "true";
            } else {
                re = "false"
            }
        }
        return re;
    }

    function validatestartdate() {
        if (ajax_validatestartdate() == "false") {
            return "<?php echo $this->lang->line('jserrstartdateinvalid'); ?>" + " (" + $("#startdate").attr("data-currentyearenddate") + ")";
        }
    }


    function verifycurrentperiode() {
        if (($("#nbrePeriode").val() < $("#nbrePeriode").attr("data-exactvalue") * 1) && ($("#nbrePeriode").val() < $("#currentnbreperiode").val())) {
            $("#nbrePeriode").val($("#nbrePeriode").attr("data-exactvalue"));
            notify("<?php echo $this->lang->line('jserrdeleteperiodefirst'); ?>", null, "error");
        }
    }

    function conf_deleteperiode(me) {
        $("#listPeriode").attr("role-deleting-ref", $(me).attr("id"));
        confirmbox("deleteperiode(" + $(me).attr("data-targetcode") + ")");
    }

    function deleteperiode(targetcode) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                targetcode: targetcode
            },
            url: "<?php echo base_url() . 'generalite/deleteperiode'; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    if ($.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        $("#" + $("#listPeriode").attr("role-deleting-ref")).parent().parent().remove();
                        reordertable("listPeriode", 1);
                        $("#currentnbreperiode").val($("#currentnbreperiode").val() * 1 - 1);
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                } else {
                    $("#startdate").val("");
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

    function edit_periode(me) {
        var tr = $(me).parents("tr");
        td_btn = $(tr).find("td:eq(4)").html();

        if (!$("#_edit_row").length) {
            $(tr).replaceWith('<tr><td class="ac" data-desc="' + $(me).parent().parent().find("td").eq(1).html() + '" data-value="' + $(me).parent().parent().find("td").eq(0).html() + '" id="edit_line">' + $(me).parent().parent().find("td").eq(0).html() + '</td>' +
                    '<td>' + $(me).parent().parent().find("td").eq(1).html() + '</td>' +
                    '<td><div class="input-group input-border"> <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span><input data-previewvalue="' + $(me).parent().parent().find("td").eq(2).html() + '"  id="edit_p_date_debut" name="edit_p_date_debut" class="datepicker no-bd validate[required, funcCall[edit_fctcheckperiode]]]" type="text" value="' + $(me).parent().parent().find("td").eq(2).html() + '" /></div></td>' +
                    '<td><div class="input-group input-border"> <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span><input data-previewvalue="' + $(me).parent().parent().find("td").eq(3).html() + '" id="edit_p_date_fin" name="edit_p_date_fin" class="datepicker no-bd validate[required, funcCall[edit_fctcheckperiode]]]" value="' + $(me).parent().parent().find("td").eq(3).html() + '" type="text" /></div></td>' +
                    '<td>' +
                    '<a data-isdeletable="' + $(me).attr("data-isdeletable") + '" href="javascript:" id="_edit_row" title="<?php echo $this->lang->line('save'); ?>" data-targetcode="' + $(me).attr("data-targetcode") + '"  onclick = "conf_update_periode(this)" class="btn btn-sm btn-primary" type="button"><i class="fa fa-save"></i></a>' +
                    '&nbsp;<a data-isdeletable="' + $(me).attr("data-isdeletable") + '" href="javascript:" title="<?php echo $this->lang->line('cancel'); ?>" data-targetcode="' + $(me).attr("data-targetcode") + '"  onclick="cancel_edit_periode(this)" class="btn btn-sm btn-warning" type="button"><i class="fa fa-times-circle "></i></button>' +
                    '</td>' +
                    '</tr>'
                    );

            $("#edit_p_date_debut, #edit_p_date_fin").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });
        } else {
            notify("<?php echo $this->lang->line('jseditnotallowed'); ?>", null, "warning");
        }
    }


    function cancel_edit_periode(me) {
        var tr = $(me).parent().parent();
        var btndelete = "";
        if ($(me).attr("data-isdeletable") === "yes") {
            btndelete = "&nbsp;<a title='<?php echo $this->lang->line('delete'); ?>' class='btn btn-danger btn-sm' data-targetcode ='" + $(me).attr("data-targetcode") + "' id='delperiod_" + $(me).attr("data-targetcode") + "' onclick='conf_deleteperiode(this)'><i class='fa fa-times-circle'></i></a>";
        }
        $(tr).replaceWith("<tr><td class='ac'>" + $("#edit_line").attr("data-value") + "</td>\n\
                                            <td>" + $("#edit_line").attr("data-desc") + "</td>  \n\
                                            <td>" + $("#edit_p_date_debut").attr("data-previewvalue") + "</td>  \n\
                                            <td>" + $("#edit_p_date_fin").attr("data-previewvalue") + "</td>  \n\
                                            <td>" + td_btn + "</td>\n\
                                    </tr>");
    }

    function conf_update_periode() {
        var v2 = $("#edit_p_date_debut").validationEngine("validate");
        var v3 = $("#edit_p_date_fin").validationEngine("validate");

        if (v2 && v3) {
            confirmbox("update_periode()");
        }
    }

    function end_edit_after_upd_periode() {
        var me = $("#_edit_row");
        var tr = $(me).parents("tr");
//                                            var btndelete = "";
//                                            if ($(me).attr("data-isdeletable") === "yes") {
//                                                btndelete = "&nbsp;<a title='<?php echo $this->lang->line('delete'); ?>' class='btn btn-danger btn-sm' data-targetcode ='" + $(me).attr("data-targetcode") + "' id='delperiod_" + $(me).attr("data-targetcode") + "' onclick='conf_deleteperiode(this)'><i class='fa fa-times-circle'></i></a>";
//                                            }
        $(tr).replaceWith("<tr><td class='ac'>" + $("#edit_line").attr("data-value") + "</td>\n\
                        <td>" + $("#edit_p_description").val() + "</td>  \n\
                        <td>" + $("#edit_p_date_debut").val() + "</td>  \n\
                        <td>" + $("#edit_p_date_fin").val() + "</td>  \n\
                        <td>" + td_btn + "</td>\n\
                </tr>");

    }


    function update_periode() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                startdate: $("#edit_p_date_debut").val(),
                enddate: $("#edit_p_date_fin").val(),
                targetcode: $("#_edit_row").attr("data-targetcode")
            },
            url: "<?php echo base_url() . 'generalite/update_periode'; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    if ($.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        end_edit_after_upd_periode();
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }

            }
        });
    }

    function edit_budget_row(me) {
        var tr = $(me).parent().parent();
        if (!$("#_edit_row").length) {
            $(tr).replaceWith('<tr><td class="ac" data-value="' + $(me).parent().parent().find("td").eq(0).html() + '" id="edit_line">' + $(me).parent().parent().find("td").eq(0).html() + '</td>' +
                    '<td><select data-previewvalue = "' + $(me).parent().parent().find("td").eq(1).html() + '" onchange="edit_activateamount(this)" class="width-100 validate[funcCall[edit_checkIfbudgetAlreadyInsert]]" name="edi_budgetCateg" id="edi_budgetCateg">\n\
                                                            </select></td>' +
                    '<td><input data-previewvalue = "' + $(me).parent().parent().find("td").eq(2).html() + '" id="edit_budgetIncome" class="validate[required]" name="edit_budgetIncome" disabled type="text" /></td>' +
                    '<td><input data-previewvalue = "' + $(me).parent().parent().find("td").eq(3).html() + '" id="edi_budgetExpense" class="validate[required]" name="edi_budgetExpense" disabled type="text" /></td>' +
                    '<td class="ac">' +
                    '<a href="javascript:" id="_edit_row" title="<?php echo $this->lang->line('save'); ?>" data-category="' + $(me).attr("data-category") + '" data-targetcode="' + $(me).attr("data-targetcode") + '"  onclick = "conf_upd_budget(this)" class="btn btn-sm btn-primary" type="button"><i class="fa fa-save"></i></a>' +
                    '&nbsp;<a href="javascript:" title="<?php echo $this->lang->line('cancel'); ?>" data-targetcode="' + $(me).attr("data-targetcode") + '"  data-category="' + $(me).attr("data-category") + '" onclick="cancel_edit_budget(this)" class="btn btn-sm btn-warning" type="button"><i class="fa fa-times-circle "></i></button>' +
                    '</td>' +
                    '</tr>');

            $("#edi_budgetCateg").empty();
            $("#edi_budgetCateg").html($("#budgetCateg").html());
            $("#edi_budgetCateg").val($(me).attr("data-category"));
            var type = $("#edi_budgetCateg option:selected").attr("data-type");
            if (type === "1") {
                $("#edit_budgetIncome").removeAttr("disabled");
                $("#edi_budgetExpense").attr("disabled", "disabled");
                $("#edit_budgetIncome").val(accounting.formatNumber($(me).parent().parent().find("td").eq(2).html(), 2));
                $("#edi_budgetExpense").val("-");
            } else {

                $("#edi_budgetExpense").removeAttr("disabled");
                $("#edit_budgetIncome").attr("disabled", "disabled");
                $("#edi_budgetExpense").val(accounting.formatNumber($(me).parent().parent().find("td").eq(3).html(), 2));
                $("#edit_budgetIncome").val("-");
            }

            $("#edi_budgetCateg").select2();

            clear_select2error();

        } else {
            notify("<?php echo $this->lang->line('jseditnotallowed'); ?>", null, "warning");
        }
    }

    function conf_delete_budget(me) {
        $("#budgetlist").attr("role-deleting-ref", $(me).attr("id"));
        confirmbox("delete_budget(" + $(me).attr("data-targetcode") + ")");
    }


    function delete_budget(targetcode) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                targetcode: targetcode
            },
            url: "<?php echo base_url() . 'generalite/delete_budget'; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    if ($.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        $("#" + $("#budgetlist").attr("role-deleting-ref")).parent().parent().remove();
                        reordertable("budgetlist", 1);
                        $("#currentnbrebudget").val($("#currentnbrebudget").val() * 1 - 1);
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                } else {
                    $("#startdate").val("");
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

    function conf_updNote() {
        confirmbox("upd_note()");
    }

    function upd_note() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                note: $("#note").val(),
                targetcode: $("#formnewAnnee").attr("targetcode")
            },
            url: "<?php echo base_url() . 'generalite/upd_note'; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    if ($.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }

            }
        });
    }

    function cancel_edit_budget(me) {
        var tr = $(me).parent().parent();
        var btn = "<a title='<?php echo $this->lang->line("edit"); ?>' class='btn btn-warning btn-sm' id='edit_bud_" + $(me).attr("data-targetcode") + "' data-targetcode='" + $(me).attr("data-targetcode") + "' data-category='" + $(me).attr("data-category") + "' onclick='edit_budget_row(this)'><i class='fa fa-pencil'></i></a>" +
                "&nbsp;<a title='<?php echo $this->lang->line('delete'); ?>' class='btn btn-danger btn-sm' data-targetcode ='" + $(me).attr("data-targetcode") + "' id='delperiod_" + $(me).attr("data-targetcode") + "' onclick='conf_delete_budget(this)'><i class='fa fa-times-circle'></i></a>";

        $(tr).replaceWith("<tr><td class='ac'>" + $("#edit_line").attr("data-value") + "</td>\n\
                        <td>" + $("#edi_budgetCateg").attr("data-previewvalue") + "</td>  \n\
                        <td>" + $("#edit_budgetIncome").attr("data-previewvalue") + "</td>  \n\
                        <td>" + $("#edi_budgetExpense").attr("data-previewvalue") + "</td>  \n\
                        <td class='ac'>" + btn + "</td>\n\
                </tr>");
    }

    function conf_upd_budget() {

        var v1 = $("#edi_budgetCateg").validationEngine("validate");
        var v2 = $("#edit_budgetIncome").validationEngine("validate");
        var v3 = $("#edi_budgetExpense").validationEngine("validate");

        if (v1 && v2 && v3) {
            confirmbox("upd_budget()");
        }

    }

    function upd_budget() {
        wait();
        var amtR = $("#edit_budgetIncome").val();
        var amtD = $("#edi_budgetExpense").val();
        var amt = ($.trim(amtR) == "-") ? accounting.unformat(amtD) : accounting.unformat(amtR);
        $.ajax({
            type: "POST",
            data: {
                categoryId: $("#edi_budgetCateg").val(),
                amount: amt,
                targetcode: $("#_edit_row").attr("data-targetcode")
            },
            url: "<?php echo base_url() . 'generalite/update_single_budget'; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    if ($.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        end_edit_after_upd_budget();
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }

            }
        });
    }

    function end_edit_after_upd_budget() {
        var me = $("#_edit_row");
        var tr = $(me).parents("tr");
        var btndelete = '<a onclick="edit_budget_row(this)" data-targetcode="' + $(me).attr("data-targetcode") + '" data-category="' + $("#edi_budgetCateg").val() + '" id="budget_row_' + $("#edi_budgetCateg").val() + '" class="btn btn-warning btn-sm" title="Editer"><i class="fa fa-pencil "></i></a>' +
                '&nbsp;<a onclick="conf_delete_budget(this)" data-targetcode="' + $(me).attr("data-targetcode") + '" class="btn btn-danger btn-sm" title="Supprimer"><i class="fa fa-times-circle "></i></a>';
        var inc = $("#edit_budgetIncome").val();
        if (inc !== "-") {
            inc = accounting.formatNumber($("#edit_budgetIncome").val(), 2);
        }

        var ex = $("#edi_budgetExpense").val();
        if (ex !== "-") {
            ex = accounting.formatNumber($("#edi_budgetExpense").val(), 2);
        }
        $(tr).replaceWith("<tr><td class='ac'>" + $("#edit_line").attr("data-value") + "</td>\n\
                                                    <td>" + $("#edi_budgetCateg option:selected").text() + "</td>  \n\
                                                    <td>" + inc + "</td>  \n\
                                                    <td>" + ex + "</td>  \n\
                                                    <td class='ac'>" + btndelete + "</td>\n\
                                            </tr>");

    }

    function edit_activateamount() {
        var type = $("#edi_budgetCateg option:selected").attr("data-type");
        if (type > 0) {
            $("#edit_budgetIncome").removeAttr("disabled");
            $("#edi_budgetExpense").attr("disabled", "disabled");
            $("#edit_budgetIncome").val("");
            $("#edi_budgetExpense").val("-");
        } else {

            $("#edi_budgetExpense").removeAttr("disabled");
            $("#edit_budgetIncome").attr("disabled", "disabled");
            $("#edi_budgetExpense").val("");
            $("#edit_budgetIncome").val("-");
        }
    }

    function conf_reactivate_year(me) {
        confirmbox("reactivate_year('" + $(me).attr("id") + "')");
    }

    function reactivate_year(me) {
        me = "#" + me;
        try {
            $(me).button("loading");
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/reactivate_year",
                data: {
                    targetcode: $("#formnewAnnee").attr("targetcode")
                },
                success: function (data) {
                    // $(me).button("reset");
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                //$(me).attr("disabled", "disabled");
                                $("#btn_conf_reactivate_year").attr("disabled", "disabled");
                                ajaxview('<?php echo base_url() ?>generalite/annee_scholaire_liste');
                                break;
                            case "error-year-exist":
                                notify("<?php echo $this->lang->line('activate_error_year_existe'); ?>", null, "warning");
                                break;
                            default:
                            case "fail":
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            $(me).button("reset");
            notify(err, null, "error");
        }
    }


    function conf_desactivate_year(me) {
        confirmbox("desactivate_year('" + $(me).attr("id") + "')");
    }

    function desactivate_year(me) {
        me = "#" + me;
        try {
            $(me).button("loading");
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/desactivate_year",
                data: {
                    targetcode: $("#formnewAnnee").attr("targetcode")
                },
                success: function (data) {
                    //$(me).button("reset");
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                //$(me).attr("disabled", "disabled");
                                $("#btn_conf_desactivate_year").attr("disabled", "disabled");
                                ajaxview('<?php echo base_url() ?>generalite/annee_scholaire_liste');
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            $(me).button("reset");
            notify(err, null, "error");
        }
    }


    function conf_activate_periode(me) {
        confirmbox("activate_periode('#" + $(me).attr("id") + "')");
    }

    function activate_periode(me) {
        try {
            $(me).button("loading");
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/activate_periode",
                data: {
                    id: $(me).attr("data-id"),
                    niveau: $(me).attr("data-niveau"),
                    statut: $(me).attr("data-statut")
                },
                success: function (data) {
                    //$(me).button("reset");
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                //$(me).attr("disabled", "disabled");
                                break;
                            case "error-periode-exist":
                                notify("<?php echo $this->lang->line('error_periode_exist'); ?>", null, "warning");
                                //$(me).attr("disabled", "disabled");
                                break;
                            case "fail":
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            $(me).button("reset");
            notify(err, null, "error");
        }
    }

    function conf_change_status(me) {
        confirmbox("periode_change_status('#" + $(me).attr("id") + "')");
    }

    function periode_change_status(me) {
        try {
            wait()
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/periode_change_status",
                data: {
                    id: $(me).attr("data-id"),
                    niveau: $(me).attr("data-niveau"),
                    statut: $(me).attr("data-statut"),
                    annee: '<?php echo $id ?>' 
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                closepopupform();
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            $(me).button("reset");
            notify(err, null, "error");
        }
    }

</script>

