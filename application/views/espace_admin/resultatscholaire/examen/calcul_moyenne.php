<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('examenan'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('calculmoy'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="moyenneannuelle_content" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('calculmoy'); ?>
    </h1>
    <!-- Table -->
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('examenan'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_calcul_moyenne')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="padding-top: 10px;" class="row">
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("option"); ?></label>
                <div class="controls">
                    <select onchange="change_display_div()" id="exam_cal_moy_option" placeholder="<?php echo $this->lang->line('option'); ?>" class="width-100">
                        <option value="examen"><?php echo $this->lang->line("moyexam"); ?></option>
                        <option value="annulle"><?php echo $this->lang->line("moyannuelleavecexam"); ?></option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                <div class="controls">
                    <select onchange="cal_moy_filter_examen()" id="exam_moy_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                <div class="controls">
                    <select onchange="cal_moy_filter_examen()" id="exam_moy_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("examen"); ?></label>
                <div class="controls">
                    <select onchange="note_clear_matiere_evaluation()" id="cal_moy_examen" name="examen" placeholder="<?php echo $this->lang->line("examen"); ?>" class="validate[required] width-100">
                        <option></option>
                        <?php $rsexamen->getSelectOption("code", FALSE, array('idFiliere', 'idNiveau', 'isUpdateable', 'calculMoyexam', 'calculMoyannuel', 'pourcentage')); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-1">
                <label class="control-label">.</label>
                <div class="controls">
                    <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="exam_moy_get_list_moyenne(this)"> <i class="fa fa-check"></i> </button>
                </div>
            </div>
        </div>
        <hr/>
        <div class="table-responsive" id="div_moyexam">
            <table class="table table-hover" id="dt_exam_lst_moy">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('matricule'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('nompren'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('tel'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('moyenne'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
        <div class="table-responsive hide" id="div_moyannuelleavecexam">
            <table class="table table-hover" id="dt_exam_lst_moy_annuelle">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('matricule'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('nompren'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('moyeval'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('moyexam'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('moyenne'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('mention'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-footer ar">
        <button id="btn_cancel_ma"  onclick="conf_cancel_moyenne_examen(this)" class="btn btn-warning"><i class="fa fa-times"></i> <?php echo $this->lang->line('cancel_moyenne'); ?></button>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_exam_lst_moy, #dt_exam_lst_moy_annuelle").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
                "iDisplayLength": 100000,
                "aLengthMenu": [100000, 200000],
                "sPaginationType": "full_numbers"
            });

            $("#moyenneannuelle_content select").select2({allowClear: true});
            clear_select2error();

        }
    });
    skipreadyfunction = true;

    function conf_generate_examen_moyenne() {
        confirmbox('generate_examen_moyenne()');
    }

    function change_display_div() {
        $('#exam_moy_filiere, #exam_moy_niveau, #cal_moy_examen').select2('val', '');
        if ($('#exam_cal_moy_option').val() == 'examen') {
            $('#div_moyexam').removeClass('hide');
            $('#div_moyannuelleavecexam').addClass('hide');
        } else {
            $('#div_moyannuelleavecexam').removeClass('hide');
            $('#div_moyexam').addClass('hide');
        }
    }

    function generate_examen_moyenne() {
        var niveau = $("#exam_moy_niveau").val(), filiere = $("#exam_moy_filiere").val(), examen = $("#cal_moy_examen").val();
        if (!niveau > 0 || !filiere > 0 || !examen > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        var oTable = $("#dt_exam_lst_moy").dataTable();
        oTable.fnClearTable();
        wait();
        closepopupform();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_generate_moyenne",
                data: {
                    option: $("#exam_moy_anneescolaire").val(),
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: filiere,
                    niveau: niveau,
                    examen: examen
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_calcul_moyenne');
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
            alert(err);
            unwait();
        }
    }

    function cal_moy_filter_examen() {
        var filiere = $("#exam_moy_filiere").val() * 1, niveau = $("#exam_moy_niveau").val() * 1;
        $("#cal_moy_examen option").each(function () {
            if ($(this).attr("data-idFiliere") * 1 == filiere && $(this).attr("data-idNiveau") * 1 == niveau) {
                $(this).removeClass("hide");
            } else {
                $(this).addClass("hide");
            }
        });
    }

    function note_clear_exam_moy_dt() {
        var oTable = $("#dt_exam_lst_moy").dataTable();
        oTable.fnClearTable();
    }

    function exam_moy_disabled_btn(me) {
        $("#btn_para_new_record_01").addClass("hide");
        $("#btn_cancel_ma").addClass("hide");
    }

    function get_moyenne_examen() {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_get_moyenne",
                data: {
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: $("#exam_moy_filiere").val(),
                    niveau: $("#exam_moy_niveau").val(),
                    examen: $("#cal_moy_examen").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var oTable = $("#dt_exam_lst_moy").dataTable();
                                oTable.fnClearTable();
                                var n = result.records.length, i = 0;
                                for (i = 0; i < n; i++) {
                                    if (result.records[0].isUpdateable) {
                                        $('#btn_cancel_ma').removeClass('hide');
                                    } else {
                                        $('#btn_cancel_ma').addClass('hide');
                                    }
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].matricule + '</td>',
                                        '<td>' + result.records[i].nompren + '</td>',
                                        '<td>' + result.records[i].tel + '</td>',
                                        '<td><div class="ac width-100">' + result.records[i].moy_exam + '</div></td>',
                                    ]);
                                }
                                break;
                            case "note_matiere_404":
                                show_note_matiere_404(result.records);
                                break;
                            case "moyenne_ue_perio_conf":
                                popupform(result.view, false, result.footer, "lg");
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

    function generate_moyenne_examen_frm() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_generate_moyenne_form",
                data: {
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: $("#exam_moy_filiere").val(),
                    niveau: $("#exam_moy_niveau").val(),
                    examen: $("#cal_moy_examen").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "moyenne_annuelle_404":
                                notify("<?php echo $this->lang->line('moyenne_annulle_se_404'); ?>", null, "warning");
                                break;
                            case "note_matiere_404":
                                show_note_matiere_404(result.records);
                                break;
                            case "moyenne_ue_perio_conf":
                                popupform(result.view, false, result.footer, "lg");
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

    function get_moyenne_annuel_examen() {
        var oTable = $("#dt_exam_lst_moy_annuelle").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_get_moyenne_annuelle",
                data: {
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: $("#exam_moy_filiere").val(),
                    niveau: $("#exam_moy_niveau").val(),
                    examen: $("#cal_moy_examen").val()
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
                                        '<td><div class="ac width-100">' + result.records[i].moy_evaluation + '</div></td>',
                                        '<td><div class="ac width-100">' + result.records[i].moy_exam + '</div></td>',
                                        '<td><div class="ac width-100">' + result.records[i].moy_finale + '</div></td>',
                                        '<td>' + result.records[i].mention + '</td>'
                                    ]);
                                }
                                break;
                            case "note_matiere_404":
                                show_note_matiere_404(result.records);
                                break;
                            case "moyenne_ue_perio_conf":
                                popupform(result.view, false, result.footer, "lg");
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

    function exam_moy_get_list_moyenne() {
        var oTable = $("#dt_exam_lst_moy").dataTable();
        oTable.fnClearTable();
        var niveau = $("#exam_moy_niveau").val(), filiere = $("#exam_moy_filiere").val(), examen = $("#cal_moy_examen").val();
        if (!niveau > 0 || !filiere > 0 || !examen > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        if ($('#exam_cal_moy_option').val() == 'examen') {
            if ($('#cal_moy_examen option:selected').attr('data-calculMoyexam') == '1') {
                get_moyenne_examen();
            } else {
                generate_moyenne_examen_frm();
            }
        } else {
            if ($('#cal_moy_examen option:selected').attr('data-calculMoyannuel') == '1') {
                get_moyenne_annuel_examen();
            } else {
                conf_generate_moyenne_annuel_examen();
            }
        }
    }
    
    function conf_generate_moyenne_annuel_examen(){
        if ($('#cal_moy_examen option:selected').attr('data-calculMoyexam') == '1') {
            confirmbox('generate_moyenne_annuel_examen()')
        } else {
            notify("<?php echo $this->lang->line('moyenne_examen_404'); ?>", null, "warning");
        }
    }
    
    function generate_moyenne_annuel_examen(){
        wait();
        var oTable = $("#dt_exam_lst_moy").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_moyenne_annuelle_generate",
                data: {
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: $("#exam_moy_filiere").val(),
                    niveau: $("#exam_moy_niveau").val(),
                    examen: $("#cal_moy_examen").val(),
                    pourcentage: $('#cal_moy_examen option:selected').attr('data-pourcentage')
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_calcul_moyenne');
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
    

    function cancel_all_moyenne_periodik(me) {
        confirmbox("ajax_cancel_all_moyenne_periodik()");
    }

    function show_note_matiere_404(records) {

        var content = '<div id="edit_discipline_case" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">' +
                '       <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">' +
                '           <h3 class="panel-title"> <span class="menu-icon">' +
                '                   <i class="fa fa-warning"></i> ' +
                '                </span><span id="title_description_displayer"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></h3>' +
                '            <div class="vd_panel-menu">' +
                '                <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>' +
                '            </div>' +
                '        </div>' +
                '        <div style="padding: 0; box-shadow: 0; " class="panel-body">' +
                '            <div style="margin:0px;" class="row">' +
                "                <div class='alert alert-warning'><p class='aj'><strong>Ooops!</strong> <?php echo $this->lang->line('list_moyenne_periode_404'); ?></p></div>" +
                '            </div>' +
                '            <div style="height:200px; overflow:auto;" class="thumbnail width-100"><div id="ul_moyenne_periode_404" class="list-group"></div>' +
                '           </div>' +
                '        </div>' +
                '    </div>';

        popupform(content);
        var n = records.length, i = 0, co = '';
        for (i = 0; i < n; i++) {
            co += "<a class='list-group-item' href='javascript:'>" + records[i].periode + "</a>"
        }
        $("#ul_moyenne_periode_404").empty().append(co);

    }

    function conf_cancel_moyenne_examen() {
        if ($('#exam_cal_moy_option').val() == 'examen') {
            confirmbox('cancel_moyenne_examen()');
        }else{
            confirmbox('cancel_moyenne_examen_annuelle()');
        }
    }
    
    function cancel_moyenne_examen_annuelle() {
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_moyenne_annuelle_cancel",
                data: {
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: $("#exam_moy_filiere").val(),
                    niveau: $("#exam_moy_niveau").val(),
                    examen: $("#cal_moy_examen").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_calcul_moyenne');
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

    function cancel_moyenne_examen() {
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_moyenne_cancel",
                data: {
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: $("#exam_moy_filiere").val(),
                    niveau: $("#exam_moy_niveau").val(),
                    examen: $("#cal_moy_examen").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_calcul_moyenne');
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


</script>

