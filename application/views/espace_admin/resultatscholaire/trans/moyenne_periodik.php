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

<div id="moyenneperiodik_content" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('moyenneperiodik'); ?>
    </h1>
    <!-- Table -->
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('moyenneperiodik'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="width-100 text-right koriss-btn-action">
            <button onclick="moyenne_par_matiere(this)" class="btn btn-primary"><i class="fa fa-folder-open"></i> <?php echo $this->lang->line('moyennparmatiere'); ?></button>
            <button style="margin-left: 5px;" onclick="moyenne_par_ue(this)" class="btn btn-primary"><i class="fa fa-folder-open"></i> <?php echo $this->lang->line('moyenneue'); ?></button>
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
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                <div class="controls">
                    <select onchange="mp_filter_periode_()" id="mp_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("periode"); ?></label>
                <div class="controls">
                    <select id="mp_periode" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                        <option></option>
                        <?php $rsperiode->getSelectOption("description", FALSE, array('idNiveau')); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-1">
                <label class="control-label">.</label>
                <div class="controls">
                    <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="mp_get_list_moyenne(this)"> <i class="fa fa-check"></i> </button>
                </div>
            </div>
        </div>
        <hr/>
        <table class="table table-hover" id="dt_lst_mp">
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
                        <?php echo $this->lang->line('moyennefinal'); ?>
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
        <button id="btn_cancel_mp"  onclick="cancel_all_moyenne_periodik(this)" class="btn btn-warning hide"><i class="fa fa-times"></i> <?php echo $this->lang->line('cancel_moyenne'); ?></button>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_lst_mp").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                        echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 50,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
            $("#mp_periode, #mp_niveau, #mp_filiere").select2({allowClear: true});
            clear_select2error();

        }
    });
    skipreadyfunction = true;
    
    function mp_filter_periode_() {
        var niveau = $('#mp_niveau').val();
        $('#mp_periode option').each(function () {
            if ($(this).attr('data-idNiveau') == niveau) {
                $(this).removeClass('hide');
            } else {
                $(this).addClass('hide');
            }
        });
    }

    function note_clear_mp_dt() {
        var oTable = $("#dt_lst_mp").dataTable();
        oTable.fnClearTable();
    }

    function mp_disabled_btn(me) {
        $("#btn_cancel_mp").addClass("hide");
    }
    
    function moyenne_par_matiere(me) {
        ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique_matiere')
    }

    function moyenne_par_ue() {
        ajaxview('<?php echo base_url(); ?>resultatscholaire/moyenne_periodique_ue')
    }

    function mp_get_list_moyenne() {
        var niveau = $("#mp_niveau").val(),
                filiere = $("#mp_filiere").val(),
                periode = $("#mp_periode").val();
        if (!niveau > 0 || !filiere > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        wait();
        var oTable = $("#dt_lst_mp").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/get_moyenne_periodik_list",
                data: {
                    filiere: filiere,
                    niveau: niveau,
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
                                    var input = "";
                                    if (result.records[i].isUpdateable == "1") {
                                        $("#btn_cancel_mp").removeClass("hide");
                                    } else {
                                        $("#btn_cancel_mp").addClass("hide");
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
                            case "moyenne_ue_404":
                                show_moyenne_ue_no_calculer(result.records);
                                break;
                            case "moyenne_ue_perio_conf":
                                popupform(result.view, false, result.footer, "lg");
                                break;
                            case "error_404_matiere_classe":
                                notify("<?php echo $this->lang->line('error_404_matiere_classe'); ?>", null, "error");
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

    function show_moyenne_ue_no_calculer(records) {

        var content = '<div id="edit_discipline_case" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">' +
                '       <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">' +
                '           <h3 class="panel-title"> <span class="menu-icon">' +
                '                   <i class="fa fa-warning"></i> ' +
                '                </span><span id="title_description_displayer"></span> <?php echo $this->lang->line('moyenneperiodik'); ?></h3>' +
                '            <div class="vd_panel-menu">' +
                '                <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>' +
                '            </div>' +
                '        </div>' +
                '        <div style="padding: 0; box-shadow: 0; " class="panel-body">' +
                '            <div style="margin:0px;" class="row">' +
                "                <div class='alert alert-warning'><p class='aj'><strong>Ooops!</strong> <?php echo $this->lang->line('list_moyenne_ue_no_calculer'); ?></p></div>" +
                '            </div>' +
                '            <div style="height:200px; overflow:auto;" class="thumbnail width-100"><div id="ul_matiere_no_moyenne_list" class="list-group"></div>' +
                '           </div>' +
                '        </div>' +
                '    </div>';

        popupform(content);
        var n = records.length, i = 0, co = '';
        for (i = 0; i < n; i++) {
            co += "<a class='list-group-item' href='javascript:'>" + records[i].ue + "</a>"
        }
        $("#ul_matiere_no_moyenne_list").empty().append(co);

    }

    function generate_moyenne_periodik(me) {
        confirmbox("ajax_generate_moyenne_periodik()");
    }

    function ajax_generate_moyenne_periodik() {
        closepopupform();
        var oTable = $("#dt_lst_mp").dataTable();
        oTable.fnClearTable();

        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_periodik",
                data: {
                    periode: $('#mp_periode').val(),
                    filiere: $('#mp_filiere').val(),
                    niveau: $('#mp_niveau').val(),
                    annee: '<?php echo $annee->id ?>'
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var n = result.records.length, i = 0;
                                for (i = 0; i < n; i++) {
                                    var input = "";
                                    if (result.records[i].isUpdateable == "1") {
                                        $("#btn_cancel_mp").removeClass("hide");
                                    }
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].matricule + '</td>',
                                        '<td>' + result.records[i].nompren + '</td>',
                                        '<td><div class="ac width-100">' + accounting.formatNumber(number_pre_acct_format(result.records[i].moy_auto), 2, ",") + '</div></td>',
                                        '<td><div class="ac width-100">' + accounting.formatNumber(number_pre_acct_format(result.records[i].moy_finale), 2) + '</div></td>',
                                        '<td><div class="ac width-100">' + result.records[i].mention + '</div></td>',
                                        '<td><div class="ac width-100">' + input + '</div></td>'
                                    ]);
                                }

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

    function ajax_cancel_all_moyenne_periodik() {
        var oTable = $("#dt_lst_mp").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/cancel_moyenne_periodik",
                data: {
                    periode: $('#mp_periode').val(),
                    filiere: $('#mp_filiere').val(),
                    niveau: $('#mp_niveau').val(),
                    annee: '<?php echo $annee->id ?>'
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                $("#btn_cancel_mp").addClass("hide");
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

    function moy_p_activate_or_unactivate(me) {
        //  $("#checke_all").prop("checked",false);
        var tr = $(me).parent().parent().parent();
        if ($(me).is(":checked")) {
            var v = $(tr).find("td:eq(4)").text();
            $(tr).find("td:eq(4)").empty();
            $($(tr).find("td:eq(4)")).append('<input type="text" data-previewvalue="' + v + '" value="' + v + '" class="width-100"/>');
            var v = $(tr).find("td:eq(5)").text();
            $(tr).find("td:eq(5)").empty();
            $($(tr).find("td:eq(5)")).append('<input type="text" data-previewvalue="' + v + '" value="' + v + '" class="width-100"/>');
        } else {
            var v = $(tr).find("td:eq(4) input").attr("data-previewvalue");
            $(tr).find("td:eq(4)").empty();
            $($(tr).find("td:eq(4)")).append("<div class='ac'>" + v + "</div>");
            var v = $(tr).find("td:eq(5) input").attr("data-previewvalue");
            $(tr).find("td:eq(5)").empty();
            $($(tr).find("td:eq(5)")).append("<div class='ac'>" + v + "</div>");
        }
    }

    function moy_p_activate_or_unactivate_all(me) {
        try {
            if ($(me).is(":checked")) {
                var oTable = $("#dt_lst_mp").DataTable();
                //oTable.page.len(1000).draw();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                    var tr = $(this).parent().parent().parent();
                    var v = $(tr).find("td:eq(4)").text();
                    if (typeof (v) != 'undefined' && v != '') {
                        $(tr).find("td:eq(4)").empty();
                        $(this).prop("checked", true);
                        $($(tr).find("td:eq(4)")).append('<input type="text" data-previewvalue="' + v + '" value="' + v + '" class="width-100"/>');

                        var v = $(tr).find("td:eq(5)").text();
                        $(tr).find("td:eq(5)").empty();
                        $($(tr).find("td:eq(5)")).append('<input type="text" data-previewvalue="' + v + '" value="' + v + '" class="width-100"/>');
                    }
                });
            } else {
                var oTable = $("#dt_lst_mp").DataTable();
                //oTable.page.len(1000).draw();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {

                    var tr = $(this).parent().parent().parent();
                    var v = $(tr).find("td:eq(4) input").attr("data-previewvalue");
                    if (typeof (v) != 'undefined') {
                        $(this).prop("checked", false);
                        $(tr).find("td:eq(4)").empty();
                        $($(tr).find("td:eq(4)")).append("<div class='ac'>" + v + "</div>");
                        v = $(tr).find("td:eq(5) input").attr("data-previewvalue");
                        $(tr).find("td:eq(5)").empty();
                        $($(tr).find("td:eq(5)")).append("<div class='ac'>" + v + "</div>");
                    }
                });
            }
        } catch (err) {
            notify(err, null, "error");
        }

    }

    function get_moyenne_periodik() {
        var oTable = $("#dt_lst_mp").DataTable();
        //oTable.page.len(1000).draw();

        var firstime = true, notes = '{"rs":[';
        $(oTable.rows().nodes()).find(':checkbox').each(function () {
            if ($(this).is(":checked")) {
                var str = '';
                if (firstime) {
                    firstime = false;
                    str = ''
                } else {
                    firstime = false;
                    str = ','
                }
                var tr = $(this).parent().parent().parent();
                var v = accounting.unformat($(tr).find("td:eq(4) input").val()),
                        appr = $(tr).find("td:eq(5) input").val();
                var etudiant = $(this).attr("data-etudiant");
                var periode = $(this).attr("data-periode");
                notes += str + '{"etudiant":"' + etudiant + '","periode":"' + periode + '", "moyenne":"' + v + '", "mention":"' + appr + '"}';
            }
        });
        notes += ']}';
        if (!firstime) {
            return notes;
        } else {
            notify("<?php echo $this->lang->line('moyennenotselected'); ?>", null, "warning");
            return false;
        }
    }

    function update_moyenne_periodik(me) {
        var moyenne = get_moyenne_periodik();
        if (moyenne) {
            confirmbox("ajax_update_moyenne_periodik()");
        }
    }

    function ajax_update_moyenne_periodik() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/update_moyenne_periodik",
                data: {
                    annee: '<?php echo $annee->id ?>',
                    moyenne: get_moyenne_periodik(),
                    target: "20e43b79d8e1f2c9424239455e3aed01"
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#dt_lst_mp").DataTable();
                        //oTable.page.len(1000).draw();
                        $(oTable.rows().nodes()).find(':checkbox').each(function () {
                            var tr = $(this).parent().parent().parent();
                            var v = accounting.formatNumber($(tr).find("td:eq(4) input").val(), 2);
                            if ($(this).is(":checked") && typeof (v) != 'undefined') {
                                $(this).prop("checked", false);
                                $(tr).find("td:eq(4)").empty();
                                $($(tr).find("td:eq(4)")).append("<div class='ac'>" + v + "</div>");
                                v = $(tr).find("td:eq(5) input").val();
                                $(tr).find("td:eq(5)").empty();
                                $($(tr).find("td:eq(5)")).append("<div class='ac'>" + v + "</div>");
                            }
                        });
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

