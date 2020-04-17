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

<div id="moyennematiere_content" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('moyennparmatiere'); ?>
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
                            <table id="list_des_evaluation" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('evaluation'); ?></th>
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
            <button id="btn_generate_moyenne_matiere" onclick="generate_moyenne_matiere(this)" class="btn vd_btn vd_btn-bevel vd_bg-green font-semibold"><i class="fa fa-send"></i> <?php echo $this->lang->line('calcul')?></button>
        </div>
    </div>

    <div id="mp_resultat_calcul" class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('moyenneparmatierannuelle'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique_matiere')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="width-100 text-right koriss-btn-action">
            <button onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
            <button  onclick="conf_generateallmoyennedis(this)" class="btn vd_btn vd_btn-bevel vd_bg-blue font-semibold "><i class="fa fa-magic"></i> <?php echo $this->lang->line('generateallmoyennedis') ?></button>
            <button  onclick="conf_cancelallmoyennedis(this)" class="btn vd_btn vd_btn-bevel vd_bg-yellow font-semibold "><i class="fa fa-magic"></i> <?php echo $this->lang->line('cancelallmoyennedis') ?></button>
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
                    <select onchange="mp_get_liste_matiere()" id="mp_periode" class="width-100" placeholder="<?php echo $this->lang->line('periode'); ?>">
                        <option></option>
                        <?php $rsperiode->getSelectOption("description", FALSE, array('idNiveau')); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("matiere"); ?></label>
                <div class="controls">
                    <select  placeholder="<?php echo $this->lang->line("matiere"); ?>" name="matiere" id="mp_matiere" class="validate[required] width-100">
                        <option></option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label">.</label>
                <div class="controls">
                    <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="get_list_moyenne_etudiant(this)"> <i class="fa fa-check"></i> </button>
                    <button class="btn btn-warning btn-sm" type="button" title="<?php echo $this->lang->line('cancel_moyenne'); ?>" onclick="cancel_all_moyenne(this)"> <i class="fa fa-times"></i> </button>
                </div>
            </div>
        </div>
        <hr/>
        <table id="list_moyenne_etudiant_mat" class="table table-hover">
            <thead>
                <tr>
                    <th class="ac">#</th>  
                    <th><?php echo $this->lang->line('matricule'); ?></th>
                    <th><?php echo $this->lang->line('nompren'); ?></th>
                    <th><?php echo $this->lang->line('tel'); ?></th>
                    <th class="ac"><?php echo $this->lang->line('moyennefinal'); ?></th>
                </tr>
            </thead>
            <tbody></tbody>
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
            var oTable = $("#list_moyenne_etudiant_mat").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 50,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

            $("#moyennematiere_content select").select2({allowClear: true});
            clear_select2error();
        }
    });
    skipreadyfunction = true;
    
    function cancel_all_moyenne() {
        var matiere = $("#mp_matiere").val(), filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        if (filiere > 0 && niveau > 0 && periode > 0 && matiere > 0 ) {
            confirmbox("ajax_cancel_all_moyenne()", "<?php echo $this->lang->line('cancelmoyenne_confirm_msg'); ?>");
        }else{
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
        }
    }

    function ajax_cancel_all_moyenne() {
        var oTable = $("#list_moyenne_etudiant_mat").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_evaluation").dataTable();
        oTable_formule.fnClearTable();
        
        var matiere = $("#mp_matiere").val(), filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/cancel_all_moyenne_periodik",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    matiere: matiere,
                    periode: periode,
                    annee: '<?php echo $annee->id ?>',
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                $("#btn_cancel_moyenne").addClass("hide");
                                $("#btn_update_moy_final").addClass("hide");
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

    function conf_cancelallmoyennedis() {
        var filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        if (filiere > 0 && niveau > 0 && periode > 0 ) {
            confirmbox('cancelallmoyennedis()');
        }else{
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
        }
    }
    
    function cancelallmoyennedis() {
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
            url: "<?php echo base_url() ?>resultatscholaire/cancel_moyenne_matiere_all",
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
    
    function conf_generateallmoyennedis() {
        var filiere = $("#mp_filiere").val(), niveau = $("#mp_niveau").val(), periode = $("#mp_periode").val();
        if (filiere > 0 && niveau > 0 && periode > 0 ) {
            confirmbox('generateallmoyennedis()');
        }else{
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
        }
    }

    function generateallmoyennedis() {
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
            url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_matiere_all",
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
    
    function generate_moyenne_matiere(me) {
        confirmbox("ajax_generate_moyenne_matiere()");
    }

    function ajax_generate_moyenne_matiere() {
        var oTable = $("#list_moyenne_etudiant_mat").dataTable();
        oTable.fnClearTable();
        var niveau = $("#mp_niveau").val(),
                periode = $("#mp_periode").val(),
                filiere = $("#mp_filiere").val(),
                matiere = $("#mp_matiere").val();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_matiere",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    matiere: matiere,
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
                                close_formule();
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

    function mp_get_liste_matiere() {
        $('#mp_matiere').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: $("#mp_filiere").val(),
                niveau: $("#mp_niveau").val(),
                periode: $('#mp_periode').val()
            },
            url: "<?php echo base_url() ?>resultatscholaire/note_get_matiere_evaluation",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.matiere.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option data-code="' + result.matiere[i].code + '"  value="' + result.matiere[i].id + '">' + result.matiere[i].description + '</option>';
                    }
                    $('#mp_matiere').append(opt);
                }
            }
        });
    }

    function get_list_moyenne_etudiant(me) {
        var oTable = $("#list_moyenne_etudiant_mat").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_evaluation").dataTable();
        oTable_formule.fnClearTable();

        var niveau = $("#mp_niveau").val(),
                periode = $("#mp_periode").val(),
                filiere = $("#mp_filiere").val(),
                matiere = $("#mp_matiere").val();
        if (!niveau > 0 || !filiere > 0 || !matiere > 0 || !niveau > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }

        wait();

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/get_moyenne_matiere_periodik",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    matiere: matiere,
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
                                        input = '<input data-idetudiant="' + result.records[i].idEtudiant + '" data-matiere="' + matiere + '" onclick="mpm_activate_or_unactivate(this)" type="checkbox">';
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
                            case "noyetcalculated":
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
                                        '<td>' + result.records[i].code + '</td>',
                                        '<td><div class="ac width-100">1</div></td>',
                                        '<td><div class="ac width-100"> y' + (i + 1) + '</div></td>'
                                    ]);
                                    if (i < n) {
                                        numerator += " + ";
                                    }
                                }
                                $("#mp_resultat_calcul").fadeOut().addClass("hide");
                                $("#panel_formule_calcul").fadeIn().removeClass("hide");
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

