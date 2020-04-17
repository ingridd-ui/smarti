<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('moyenneannuelle'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('moyannuellesansexam'); ?>
    </h1>
    <!-- Table -->
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('moyenneannuelle'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_annuelle')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="padding-top: 10px;" class="row">
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                <div class="controls">
                    <select id="ma_anneescolaire" placeholder="<?php echo $this->lang->line('anneescholaire'); ?>" class="width-100">
                        <?php $rsAnnee->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                <div class="controls">
                    <select onchange="note_clear_ma_dt()" id="ma_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                <div class="controls">
                    <select onchange="note_clear_ma_dt()" id="ma_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-1">
                <label class="control-label">.</label>
                <div class="controls">
                    <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="ma_get_list_moyenne(this)"> <i class="fa fa-check"></i> </button>
                </div>
            </div>
        </div>
        <hr/>
        <table class="table table-hover" id="dt_lst_ma">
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
                    <th class="ac">
                        <?php echo $this->lang->line('mention'); ?>
                    </th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>

    </div>

    <div class="panel-footer ar">
        <button id="btn_cancel_ma"  onclick="conf_cancel_moyenne_annuelle(this)" class="btn btn-warning hide"><i class="fa fa-times"></i> <?php echo $this->lang->line('cancel_moyenne'); ?></button>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_lst_ma").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                        echo $this->session->userdata('language');
                        ;
                        ?>.js"},
                "iDisplayLength": 50,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

            $("#moyenneannuelle_content select").select2({allowClear: true});
            clear_select2error();

        }
    });
    skipreadyfunction = true;

    function note_clear_ma_dt() {
        var oTable = $("#dt_lst_ma").dataTable();
        oTable.fnClearTable();
    }

    function ma_disabled_btn(me) {
        $("#btn_para_new_record_01").addClass("hide");
        $("#btn_cancel_ma").addClass("hide");
    }

    function ma_get_list_moyenne() {
        var niveau = $("#ma_niveau").val(), filiere = $("#ma_filiere").val();
        if (!niveau > 0 || !filiere > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        wait();
        var oTable = $("#dt_lst_ma").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/get_moyenne_annuelle",
                data: {
                    annee: $("#ma_anneescolaire").val(),
                    filiere: filiere,
                    niveau: niveau,
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var n = result.records.length, i = 0;
                                for (i = 0; i < n; i++) {
                                    if(result.records[0].isUpdateable){
                                        $('#btn_cancel_ma').removeClass('hide');
                                    } else {
                                        $('#btn_cancel_ma').addClass('hide');
                                    }
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].matricule + '</td>',
                                        '<td>' + result.records[i].nompren + '</td>',
                                        '<td>' + result.records[i].tel + '</td>',
                                        '<td><div class="ac width-100">' + result.records[i].moy_finale + '</div></td>',
                                        '<td><div class="ac width-100">' + result.records[i].mention + '</div></td>'
                                    ]);
                                }
                                break;
                            case "moyenne_periode_404":
                                show_moyenne_ue_no_calculer(result.records);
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

    function cancel_all_moyenne_periodik(me) {
        confirmbox("ajax_cancel_all_moyenne_periodik()");
    }
    
    function show_moyenne_ue_no_calculer(records) {

        var content = '<div id="edit_discipline_case" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">' +
                '       <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">' +
                '           <h3 class="panel-title"> <span class="menu-icon">' +
                '                   <i class="fa fa-warning"></i> ' +
                '                </span><span id="title_description_displayer"></span> <?php echo $this->lang->line('moyenneannuelle'); ?></h3>' +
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
    
    function conf_cancel_moyenne_annuelle(){
        confirmbox('cancel_moyenne_annuelle()');
    }
    
    function cancel_moyenne_annuelle(){
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/cancel_moyenne_annuelle",
                data: {
                    annee: $('#ma_anneescolaire').val(),
                    filiere: $('#ma_filiere').val(),
                    niveau: $('#ma_niveau').val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var oTable = $("#dt_lst_ma").dataTable();
                                oTable.fnClearTable();
                                $("#btn_cancel_ma").addClass("hide");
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
    
    function conf_generate_moyenne_annuelle(){
        confirmbox('generate_moyenne_annuelle()');
    }
    
    function generate_moyenne_annuelle() {
        closepopupform();
        var oTable = $("#dt_lst_ma").dataTable();
        oTable.fnClearTable();

        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_annuelle",
                data: {
                    annee: $('#ma_anneescolaire').val(),
                    filiere: $('#ma_filiere').val(),
                    niveau: $('#ma_niveau').val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var n = result.records.length, i = 0;
                                for (i = 0; i < n; i++) {
                                    if(result.records[0].isUpdateable){
                                        $('#btn_cancel_ma').removeClass('hide');
                                    } else {
                                        $('#btn_cancel_ma').addClass('hide');
                                    }
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].matricule + '</td>',
                                        '<td>' + result.records[i].nompren + '</td>',
                                        '<td>' + result.records[i].tel + '</td>',
                                        '<td><div class="ac width-100">' + result.records[i].moy_finale + '</div></td>',
                                        '<td><div class="ac width-100">' + result.records[i].mention + '</div></td>'
                                    ]);
                                }
                                $("#btn_cancel_ma").removeClass("hide");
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

