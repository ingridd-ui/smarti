<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('moyenneperiodik'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="moyenneue_content" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('moyenneue'); ?>
    </h1>
    <div id="panel_formule_calcul" class="panel widget light-widget panel-bd-top hide">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('generatemoy'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div onclick="close_moy_cal_form()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="padding: 0; box-shadow: 0; " class="panel-body">
            <div style="margin:0;" class="row">
                <div class="col-md-8">
                    <div style="margin-bottom:0;" class="panel widget light-widgett">
                        <div style="padding:5px 15px;" class="panel-body">
                            <table id="list_des_moyenne" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('matiere'); ?></th>
                                        <th class="ac"><?php echo $this->lang->line('coefficient'); ?></th>
                                        <th class="ac"><?php echo $this->lang->line('variable'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                <div style="margin-bottom:0;" class="panel widget light-widget panel-bd-left">
                    <div style="padding:5px 15px;" class="panel-body">
                        <div class="alert alert-info aj">
                            <strong><h4><?php echo $this->lang->line('note'); ?>:</h4></strong>
                            <?php echo $this->lang->line('formuule_note'); ?>
                        </div>
                        <div class="alert alert-success">
                            <strong><h4><?php echo $this->lang->line('formule'); ?>:</h4></strong>
                            m(x) = <div style="display: inline-block; vertical-align: middle; margin: 0 0.2em 0.4ex">
                                <div> <span style="display: block; padding-top: 0.15em; text-align: center;">&nbsp;k1y1 + k2y2 ... + knyn&nbsp;</span>  
                                    <span style="display: block; padding-top: 0.15em; border-top: thin solid black; text-align: center;">&nbsp;k1+k2+....kn&nbsp;</span> </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
        <div class="panel-footer ar">
            <button id="btn_generate_moyenne_matiere" onclick="conf_generateallmoyenneue(this)" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold"><i class="fa fa-send"></i> <?php echo $this->lang->line('calcul')?></button>
        </div>
    </div>

    <div id="mp_resultat_calcul" class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('moyenneparmatierannuelle'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique_ue')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="width-100 text-right koriss-btn-action">
            <button onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
            <button  onclick="conf_ajax_generate_moyenne_ue_all(this)" class="btn vd_btn vd_btn-bevel vd_bg-blue font-semibold "><i class="fa fa-magic"></i> <?php echo $this->lang->line('generateallmoyennedis') ?></button>
            <button  onclick="conf_cancelallmoyenne_ue(this)" class="btn vd_btn vd_btn-bevel vd_bg-yellow font-semibold "><i class="fa fa-magic"></i> <?php echo $this->lang->line('cancelallmoyennedis') ?></button>
        </div>
        <div style="padding-top: 10px;" class="row">
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                <div class="controls">
                    <select onchange="note_clear_mp_dt()" id="mp_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                <div class="controls">
                    <select onchange="mp_filter_periode()" id="mp_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("periode"); ?></label>
                <div class="controls">
                    <select onchange="mp_get_lst_ue()" id="mp_periode" class="width-100" placeholder="<?php echo $this->lang->line('periode'); ?>">
                        <option></option>
                        <?php $rsperiode->getSelectOption("description", FALSE, array('idNiveau')); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("ue"); ?></label>
                <div class="controls">
                    <select placeholder="<?php echo $this->lang->line("ue"); ?>" name="ue" id="mp_ue" class="validate[required] width-100">
                        <option></option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label">.</label>
                <div class="controls">
                    <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="get_list_moy_ue_etudiant(this)"> <i class="fa fa-check"></i> </button>
                    <button class="btn btn-warning btn-sm" type="button" title="<?php echo $this->lang->line('cancel_moyenne'); ?>" onclick="cancel_all_moyenne_ue(this)"> <i class="fa fa-times"></i> </button>
                </div>
            </div>
        </div>
        <hr/>
        <table id="dt_moyenne_ue_etud" class="table table-hover">
            <thead>
                <tr>
                    <th class="ac">#</th>  
                    <th><?php echo $this->lang->line('matricule'); ?></th>
                    <th><?php echo $this->lang->line('nompren'); ?></th>
                    <th><?php echo $this->lang->line('tel'); ?></th>
                    <th><?php echo $this->lang->line('moyennefinal'); ?></th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <div class="panel-footer ar">
            <button onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
            <button id="btn_cancel_mp"  onclick="cancel_all_moyenne_periodik(this)" class="btn btn-warning hide"><i class="fa fa-times"></i> <?php echo $this->lang->line('cancel_moyenne'); ?></button>
        </div>
    </div>

    
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_moyenne_ue_etud").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 50,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

            $("#moyenneue_content select").select2({allowClear: true});
            clear_select2error();
        }
    });
    skipreadyfunction = true;
    
    function cancel_all_moyenne_ue() {
        var niveau = $("#mp_niveau").val(),
                periode = $("#mp_periode").val(),
                filiere = $("#mp_filiere").val(),
                ue = $("#mp_ue").val();
        if (!niveau > 0 || !filiere > 0 || !ue > 0 || !periode > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        confirmbox("ajax_cancel_all_moyenne_ue()", "<?php echo $this->lang->line('cancelmoyenne_confirm_msg'); ?>");
    }

    function ajax_cancel_all_moyenne_ue() {
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_moyenne").dataTable();
        oTable_formule.fnClearTable();

        var niveau = $("#mp_niveau").val(),
                periode = $("#mp_periode").val(),
                filiere = $("#mp_filiere").val(),
                ue = $("#mp_ue").val();
        wait();

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/cancel_all_moyenne_ue_periodik",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    ue: ue,
                    periode: periode,
                    annee: '<?php echo $annee->id ?>',
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }
    
    function conf_cancelallmoyenne_ue() {
        var filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        if (filiere > 0 && niveau > 0 && periode > 0 ) {
            confirmbox('cancelallmoyenne_ue()');
        }else{
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
        }
    }
    
    function cancelallmoyenne_ue() {
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();
        var filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        closepopupform();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: filiere,
                niveau: niveau,
                periode: periode,
                annee: '<?php echo $annee->id ?>',
            },
            url: "<?php echo base_url() ?>resultatscholaire/cancel_moyenne_ue_all",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                       case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            break;
                        default:
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            }
        });
    }
    
    function conf_ajax_generate_moyenne_ue_all() {
        var filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        if (filiere > 0 && niveau > 0 && periode > 0 ) {
            confirmbox('ajax_generate_moyenne_ue_all()');
        }else{
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
        }
    }

    function ajax_generate_moyenne_ue_all() {
        var filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        closepopupform();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: filiere,
                niveau: niveau,
                periode: periode,
                annee: '<?php echo $annee->id ?>',
            },
            url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_ue_all",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                       case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            break;
                        default:
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            }
        });
    }
    
    function conf_generateallmoyenneue() {
        var niveau = $("#mp_niveau").val(),
                periode = $("#mp_periode").val(),
                filiere = $("#mp_filiere").val(),
                ue = $("#mp_ue").val();
        if (!niveau > 0 || !filiere > 0 || !periode > 0 || !ue > 0 ) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        confirmbox('generateallmoyenneue()');
    }

    function generateallmoyenneue() {
        var niveau = $("#mp_niveau").val(),
                periode = $("#mp_periode").val(),
                filiere = $("#mp_filiere").val(),
                ue = $("#mp_ue").val();
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_ue",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    periode: periode,
                    ue: ue,
                    annee: '<?php echo $annee->id ?>',
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                var n = result.records.length, i = 0;
                                for (i = 0; i < n; i++) {
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].matricule + '</td>',
                                        '<td>' + result.records[i].nompren + '</td>',
                                        '<td>' + result.records[i].tel + '</td>',
                                        '<td><div class="ac width-100">' + result.records[i].moy_finale + '</div></td>',
                                    ]);
                                }
                                close_moy_cal_form();
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }

    function close_moy_cal_form(){
        $("#panel_formule_calcul").fadeOut().addClass("hide");
        $("#mp_resultat_calcul").fadeIn().removeClass("hide");
    }

    function mp_filter_periode() {
        var niveau = $('#mp_niveau').val();
        $('#mp_periode option').each(function () {
            if ($(this).attr('data-idNiveau') == niveau) {
                $(this).removeClass('hide');
            } else {
                $(this).addClass('hide');
            }
        });
    }

    function mp_get_lst_ue() {
        $('#mp_ue').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: $("#mp_filiere").val(),
                niveau: $("#mp_niveau").val(),
                periode: $('#mp_periode').val()
            },
            url: "<?php echo base_url() ?>resultatscholaire/get_list_ue_by_filiere_niveau",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                    }
                    $('#mp_ue').append(opt);
                }
            }
        });
    }

    function get_list_moy_ue_etudiant(me) {
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_moyenne").dataTable();
        oTable_formule.fnClearTable();
        
        var niveau = $("#mp_niveau").val(),
                periode = $("#mp_periode").val(),
                filiere = $("#mp_filiere").val(),
                ue = $("#mp_ue").val();
        if (!niveau > 0 || !filiere > 0 || !periode > 0 || !ue > 0 ) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/get_moyenne_ue",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    ue: ue,
                    periode: periode,
                    annee: '<?php echo $annee->id ?>',
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":

                                var n = result.records.length, i = 0;
                                var input = "";
                                for (i = 0; i < n; i++) {
                                    if (result.records[i].isUpdatable == "1") {
                                        input = '<input data-ue="' + $('#moy_ue_ue').val() + '" data-idetudiant="' + result.records[i].idEtudiant + '" onclick="mue_activate_or_unactivate(this)" type="checkbox">';
                                    }
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].matricule + '</td>',
                                        '<td>' + result.records[i].nompren + '</td>',
                                        '<td>' + result.records[i].tel + '</td>',
                                        '<td><div class="ac width-100">' + result.records[i].moy_finale + '</div></td>',
                                    ]);
                                }
                                if (input == "") {
                                    $("#btn_cancel_moyenne").addClass("hide");
                                    $("#btn_update_moy_final").addClass("hide");
                                } else {
                                    $("#btn_cancel_moyenne").removeClass("hide");
                                    $("#btn_update_moy_final").removeClass("hide");
                                }
                                break;
                            case "conf_calcul" :
                                notify("<?php echo $this->lang->line('moyennenoyetcalculated'); ?>", null, "info");

                                var n = result.records.length, i = 0
                                numerator = "", totalcoef = 0;

                                for (i = 0; i < n; i++) {
                                    if (result.records[i].coefficient > 1) {
                                        numerator += result.records[i].coefficient;
                                    }
                                    totalcoef += result.records[i].coefficient;
                                    numerator += "y" + (i + 1);
                                    var a = oTable_formule.fnAddData([
                                        '<td><span title="' + result.records[i].description + '">' + result.records[i].code + '</span></td>',
                                        '<td><div class="ac width-100">' + result.records[i].coefficient + '</div></td>',
                                        '<td><div class="ac width-100"> y' + (i + 1) + '</div></td>'
                                    ]);
                                    if (i < n) {
                                        numerator += " + ";
                                    }
                                }

                                $("#mp_resultat_calcul").fadeOut().addClass("hide");
                                $("#panel_formule_calcul").fadeIn().removeClass("hide");
                                
                                break;
                            case "moyenne_not_calculer":
                                var oTable_ = $("#list_des_moyenne_no_calculer").dataTable();
                                oTable_.fnClearTable();
                                var n = result.records.length, i = 0
                                for (i = 0; i < n; i++) {
                                    var a = oTable_.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].code + '</td>',
                                        '<td>' + result.records[i].description + '</td>'

                                    ]);
                                }
                                $("#list_etudiant_moyenne").fadeOut().addClass("hide");
                                $("#btn_import_matiere_moyenne").addClass("hide");
                                $("#btn_cancel_moyenne").addClass("hide");
                                $("#btn_update_moy_final").addClass("hide");
                                $("#frm_liste_mat_moy_no_cal").fadeIn().removeClass("hide");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }




</script>

