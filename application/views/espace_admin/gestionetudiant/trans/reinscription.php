<style>
    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

    #option_panel .form-wizard .nav > li > a {
        padding: 7px;
    }
</style>
<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('reinscription'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('reinscription'); ?>
    </h1>
    <form data-targetyear="" data-have-profile-picture="no" data-delete-current-profile="false" data-current-target="" id="form_inscription" data-current-step="1" class="form-horizontal">
        <div class="row">
            <div class="col-md-12">
                <div id="inscription_steps" data-target="00" class="panel widget light-widget panel-bd-top">
                    <div class="panel-heading bordered">
                        <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('reinscription_process'); ?></h3>
                        <div class="vd_panel-menu">
                            <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/reinscription')" > <i class="fa fa-refresh"></i> </div>
                            <div data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('reinscription'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                            <div  data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                        </div>
                        <!-- vd_panel-menu --> 
                    </div>
                    <div class="panel-body-list">
                        <input type="hidden" data-next="<?php echo (isset($ny_id)) ? $ny_id : 0; ?>" data-current="<?php echo (isset($cy_id)) ? $cy_id : 0; ?>" id="year_id" />
                        <div class="form-wizard condensed" id="wizard-3">
                            <ul class="nav nav-pills nav-justified">
                                <li id="step_header_1" class="active"><a href="javascript:" onclick="move_step_to(0)">
                                        <div class="menu-icon"> 1 </div>
                                        <?php echo $this->lang->line('parameter'); ?> </a></li>
                                <li id="step_header_2" class=""><a  href="javascript:" >
                                        <div class="menu-icon"> 2 </div>
                                        <?php echo $this->lang->line('histotique'); ?> </a></li>
                                <li id="step_header_3" class=""><a  href="javascript:" >
                                        <div class="menu-icon"> 3 </div>
                                        <?php echo $this->lang->line('reinscription'); ?> </a></li>

                                <li id="step_header_4" class=""><a href="javascript:">
                                        <div class="menu-icon"> 4 </div>
                                        <?php echo $this->lang->line('confirm'); ?> </a></li>
                            </ul>
                            <div  class="tab-content no-bd pd-10">
                                <div id="reinscription_step_1" style="min-height:340px;"  class="tab-pane active">
                                    <div class="row">
                                        <div class="col-md-2 hide">
                                            <label class="control-label"> <input type="checkbox" id="para_ck_matricule" onchange="reins_change_para_state(this)" /> <?php echo $this->lang->line("matricule"); ?></label>
                                            <div class="controls">
                                                <input disabled type="text" id="reinscription_para_matricule" placeholder="<?php echo $this->lang->line("matricule"); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="control-label"><?php echo $this->lang->line("dernierannee"); ?></label>
                                            <div class="controls">
                                                <select id="reinscription_previewyear" placeholder="<?php echo $this->lang->line('dernierannee'); ?>" class="width-100">
                                                    <?php $rsAnnee->getSelectOption("description"); ?>
                                                    <option value="cancel"><?php echo $this->lang->line("insannulle"); ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                            <div class="controls">
                                                <select id="reinscription_filiere_search" class="width-100">
                                                    <option></option>
                                                    <?php $rsfiliere->getSelectOption("description"); ?>
                                                </select> 
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                            <div class="controls">
                                                <select id="reinscription_niveau_search" class="width-100">
                                                    <option></option>
                                                    <?php $rsniveau->getSelectOption("description"); ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="control-label"></label>
                                            <div class="controls">
                                                <button onclick="reinscription_search()" type="button" class="btn btn-primary" ><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <hr/>
                                    <div style="margin-top: -10px; margin-right: -10px; margin-left: -10px; padding-top: 10px; min-height: 300px;" id="search_result" class="row table-responsive">
                                        <table id="list_etudiant" class="table table-hover" >
                                            <thead>
                                                <tr>
                                                    <th class="ac" style="max-width:30px;">#</th>
                                                    <th><?php echo $this->lang->line('matricule'); ?></th>
                                                    <th><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></th>
                                                    <th><?php echo $this->lang->line('tel'); ?></th>
                                                    <th><?php echo $this->lang->line('montantreporter'); ?></th>
                                                    <th class="ac" style="max-width:20px;">
                                                        <?php echo $this->lang->line("action"); ?>
                                                    </th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <div class="form-actions wizard mgtp-20">
                                        <div style="margin-right:0px;" class="row mgbt-xs-0">
                                            <div class="text-right"> <a href="javascript:" id="btn_incript_step_next" onclick="move_step_to_historique()" class="btn vd_btn next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div id="reinscription_step_2" style="min-height:340px;" class="tab-pane">
                                    <table id="lst_historique" class="table table-hover" >
                                        <thead>
                                            <tr>
                                                <th class="ac" style="max-width:30px;">#</th>
                                                <th><?php echo $this->lang->line('annee'); ?></th>
                                                <th><?php echo $this->lang->line('filiere'); ?></th>
                                                <th><?php echo $this->lang->line('niveau'); ?></th>
                                                <th class="ac"><?php echo $this->lang->line('moyfinale'); ?></th>
                                                <th class="ar"><?php echo $this->lang->line('montantreporter'); ?></th>
                                            </tr>
                                        </thead>
                                    </table>
                                    <div class="form-actions wizard mgtp-20">
                                        <div style="margin-right:0px;" class="row mgbt-xs-0">
                                            <div class="col-xs-6"> <a id="btn_incript_step_prevews" onclick="move_to_parametre()" class="btn vd_btn prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a> </div>
                                            <div class="text-right"> <a href="javascript:" id="btn_incript_step_next" onclick="move_step_reinscription()" class="btn vd_btn next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div id="reinscription_step_3" style="min-height:340px;" class="tab-pane">
                                    <div style="margin:0;" class="row">
                                        <div class="col-md-6">
                                            <div style="margin-bottom: 0px; padding-top: 15px;"  class="panel widget light-widget panel-bd-left">
                                                <div style="padding:5px 15px;" class="panel-body">
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <div class="label-wrapper">
                                                                <label class="control-label"><?php echo $this->lang->line('montantreporter'); ?></label>
                                                            </div>
                                                            <div>
                                                                <input id="montantreporter" name="montantreporter" type="text" class="width-100" placeholder="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <div class="label-wrapper">
                                                                <label class="control-label"><?php echo $this->lang->line('intake'); ?></label>
                                                            </div>
                                                            <div>
                                                                <select id="reins_intake" name="reins_intake" class="validate[required] width-100">
                                                                    <option value="<?php echo $cy_id; ?>"><?php echo $cy_des; ?></option>
                                                                    <?php echo (isset($ny_id)) ? '<option value="' . $ny_id . '">' . $ny_des . '</option>' : '' ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <div class="label-wrapper">
                                                                <label class="control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                                            </div>
                                                            <div>
                                                                <select id="reinscription_filiere" name="reinscription_filiere" class="width-100 validate[required]">
                                                                    <option></option>
                                                                    <?php $rsfiliere->getSelectOption("description"); ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="col-md-12">
                                                            <div class="label-wrapper">
                                                                <label class="control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                                            </div>
                                                            <div>
                                                                <select id="reinscription_niveau" name="reinscription_niveau" class="width-100 validate[required, funcCall[fctvalidate_reinscription]]">
                                                                    <option></option>
                                                                    <?php $rsniveau->getSelectOption("description"); ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-actions wizard mgtp-20">
                                        <div style="margin-right:0px;" class="row mgbt-xs-0">
                                            <div class="col-xs-6"> <a id="btn_incript_step_prevews" onclick="move_to_historique()" class="btn vd_btn prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a> </div>
                                            <div class="text-right"> <a href="javascript:" id="btn_incript_step_next" onclick="move_step_to_confirm()" class="btn vd_btn next"><?php echo $this->lang->line('next'); ?> <span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-right"></i></span></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div id="reinscription_step_4" style="min-height:340px;"  class="tab-pane">
                                    <div class="panel widget panel-bd-left light-widget">
                                        <div class="panel-body">
                                            <h2 class="font-light aj"> <?php echo $this->lang->line('conf_msg_saving') . " <span id='year_inscription_des' class='vd_googleplus'></span>"; ?></h2>
                                            <br/>
                                            <h2 class="font-light aj"><?php echo $this->lang->line('conf_msg_no_error_found'); ?></h2>
                                            <br/>
                                            <h2 class="font-light aj">
                                                <?php echo $this->lang->line('conf_clik_to_save'); ?>
                                                <?php echo $this->lang->line('rediirect_option'); ?>
                                                <input data-on-text="<?php echo $this->lang->line('yes'); ?>"  
                                                       data-off-text=" <?php echo $this->lang->line('no'); ?>" 
                                                       name="rediirect_option" type="checkbox" 
                                                       data-wrapper-class="success"
                                                       data-size="small" data-rel="switch"
                                                       id="rediirect_option"
                                                       />
                                            </h2>
                                        </div>
                                    </div>
                                    <div class="form-actions wizard mgtp-20">
                                        <div style="margin-right:0px;" class="row mgbt-xs-0">
                                            <div class="col-xs-6"> <a id="btn_incript_step_prevews" onclick="move_to_pre_reinscription()" class="btn vd_btn prev"><span class="menu-icon"><i class="fa fa-fw fa-chevron-circle-left"></i></span><?php echo $this->lang->line('previous'); ?></a> </div>
                                            <div class="text-right"> <a href="javascript:" id="btn_incript_step_next" onclick="conf_save_reinscription()" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold"><span class="menu-icon"><i class="fa fa-save"></i> </span> <?php echo $this->lang->line('save'); ?></a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Panel Widget --> 
            </div>
            <!-- col-md-12 --> 
        </div>
    </form>   
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {
        $("#form_inscription").validationEngine("attach", {scroll: false});
        if (!skipreadyfunction) {

            var oTable = $("#list_etudiant").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                                echo $this->session->userdata('language');
                                                ;
                                                ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

            $("#rediirect_option").bootstrapSwitch();
            $("#form_inscription select").select2();
            clear_select2error();
        }
    });

    function reins_change_para_state(me) {
        $('#reinscription_para_matricule').val('');
        if ($(me).is(':checked')) {
            $('#reinscription_para_matricule').prop('disabled', false);
            $('#reinscription_previewyear').prop('disabled', true);
            $('#reinscription_filiere_search').prop('disabled', true);
            $('#reinscription_niveau_search').prop('disabled', true);
        } else {
            $('#reinscription_para_matricule').prop('disabled', true);
            $('#reinscription_previewyear').prop('disabled', false);
            $('#reinscription_filiere_search').prop('disabled', false);
            $('#reinscription_niveau_search').prop('disabled', false);
        }
    }

    function reinscription_search() {
        try {
            var oTable = $("#list_etudiant").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_get_list",
                type: "post",
                data: {
                    matricule: $("#reinscription_para_matricule").val(),
                    annee: $("#reinscription_previewyear").val(),
                    filiere: $("#reinscription_filiere_search").val(),
                    niveau: $("#reinscription_niveau_search").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].tel + '</td>',
                                    '<td><div class="ar width-100">' + result.records[i].solde + '</div></td>',
                                    '<td>\
                                        <div class="ac width-100"> <input data-solde="' + result.records[i].solde + '" value="' + result.records[i].id + '"  type="radio" name="reins_radio_etudiant" /></div>\
                                    </td>'
                                ]);
                            }
                        } else {
                            notify("<?php echo $this->lang->line('notfoundetudiant'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            unwait();
        }
    }

    function move_step_to_historique() {
        try {
            var oTable = $("#lst_historique").dataTable();
            oTable.fnClearTable();
            $("#reinscription_step_2").addClass("active");
            $("#step_header_2").addClass("active");
            $("#reinscription_step_1").removeClass("active");
            $("#step_header_1").removeClass("active");
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_get_historique_inscription",
                type: "post",
                data: {
                    etudiant: $("#list_etudiant input[type=radio]:checked").val()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].annee + '</td>',
                                    '<td>' + result.records[i].filiere + '</td>',
                                    '<td>' + result.records[i].niveau + '</td>',
                                    '<td><div class="ac width-100">' + result.records[i].mf + '</div></td>',
                                    '<td><div class="ar width-100">' + result.records[i].solde + '</div></td>',
                                    '<td>\
                                        <div class="ac width-100"> <input value="' + result.records[i].id + '"  type="radio" name="reins_radio_etudiant" /></div>\
                                    </td>'
                                ]);
                            }
                        } else {
                            notify("<?php echo $this->lang->line('notfoundetudiant'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            unwait();
        }
    }

    function move_step_to(rowIndex) {
        var curr = $("#form_inscription").attr("data-current-step");
        if (curr * 1 == 1) {
            if (!$("#list_etudiant input[type=radio]:checked").length) {
                notify("<?php echo $this->lang->line('please_select_etudiant'); ?>", null, "warning");
                return 0;
            }
        }

        if (!$("#reins_intake").validationEngine("validate") || !$("#reinscription_filiere").validationEngine("validate") || !$("#reinscription_niveau").validationEngine("validate")) {
            return 0;
        }

        if (rowIndex < 1) {
            rowIndex = 1;
        }

        if (rowIndex * 1 >= 3) {
            $("#year_inscription_des").text($("#reins_intake option:selected").text());
            $("#btn_incript_step_next").html("<i class='fa fa-save'></i> <?php echo $this->lang->line('finish'); ?> ");
            $("#btn_incript_step_next").attr("class", "btn vd_btn vd_btn-bevel vd_bg-green font-semibold");
        } else {
            $("#btn_incript_step_next").html("<?php echo $this->lang->line('next'); ?><i class='fa fa-fw fa-chevron-circle-right'></i>");
            $("#btn_incript_step_next").attr("class", "btn vd_btn next");
        }

        if (rowIndex >= 4) {
            rowIndex = 1;
            conf_save_reinscription();
            return 0;
        }

        $("#reinscription_step_" + curr).removeClass("active");
        $("#step_header_" + curr).removeClass("active");

        $("#reinscription_step_" + rowIndex).addClass("active");
        $("#step_header_" + rowIndex).addClass("active");

        $("#form_inscription").attr("data-current-step", rowIndex);
    }

    function fctvalidate_reinscription() {
        if (ajax_validate_reinscription() == "exist") {
            return "<?php echo $this->lang->line('etudiantdejainscrit'); ?>";
        }
    }

    function ajax_validate_reinscription() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                etudiant: $("#list_etudiant input[type=radio]:checked").val(),
                annee: $("#reins_intake").val(),
                filiere: $("#reinscription_filiere").val(),
                niveau: $("#reinscription_niveau").val()
            },
            url: "<?php echo base_url() . 'gestionetudiant/reinscription_validate'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    re = $.trim(result.status);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }

    function conf_save_reinscription() {
        confirmbox("ajax_save_reinscription()");
    }

    function ajax_save_reinscription() {
        try {
            if (!$("#list_etudiant input[type=radio]:checked").length) {
                notify("<?php echo $this->lang->line('please_select_etudiant'); ?>", null, "warning");
                return 0;
            }
            var idEtudiant = $("#list_etudiant input[type=radio]:checked").val();
            wait();
            $.ajax({
                type: "POST",
                async: false,
                url: "<?php echo base_url(); ?>gestionetudiant/reinscription_save",
                data: {
                    etudiant: idEtudiant,
                    annee: $("#reins_intake").val(),
                    filiere: $("#reinscription_filiere").val(),
                    niveau: $("#reinscription_niveau").val(),
                    montant_reporter: $("#montantreporter").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                            if ($("#rediirect_option").bootstrapSwitch("state")) {
                                ajaxview('<?php echo base_url(); ?>gestionetudiant/reinscription')
                            } else {
                                ajaxview('<?php echo base_url(); ?>home/index')
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

    function move_to_parametre() {
        $("#reinscription_step_1").addClass("active");
        $("#step_header_1").addClass("active");
        $("#reinscription_step_2").removeClass("active");
        $("#step_header_2").removeClass("active");
    }

    function move_step_reinscription() {
        $('#montantreporter').val($("#list_etudiant input[type=radio]:checked").attr('data-solde'));
        $("#reinscription_step_3").addClass("active");
        $("#step_header_3").addClass("active");
        $("#reinscription_step_2").removeClass("active");
        $("#step_header_2").removeClass("active");
    }
    
    function move_to_historique(){
        $("#reinscription_step_2").addClass("active");
        $("#step_header_2").addClass("active");
        $("#reinscription_step_3").removeClass("active");
        $("#step_header_3").removeClass("active");
    }
    
    function move_step_to_confirm(){
        if (!$("#reins_intake").validationEngine("validate") || !$("#reinscription_filiere").validationEngine("validate") || !$("#reinscription_niveau").validationEngine("validate")) {
            return 0;
        }
        $("#reinscription_step_4").addClass("active");
        $("#step_header_4").addClass("active");
        $("#reinscription_step_3").removeClass("active");
        $("#step_header_3").removeClass("active");
    }
    
    function move_to_pre_reinscription(){
        $("#reinscription_step_3").addClass("active");
        $("#step_header_3").addClass("active");
        $("#reinscription_step_4").removeClass("active");
        $("#step_header_4").removeClass("active");
    }

</script>

