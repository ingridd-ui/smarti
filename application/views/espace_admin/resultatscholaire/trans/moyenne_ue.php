<div id="frm_liste_mat_moy_no_cal" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-bookmark-o"></i> 
            </span><?php echo $this->lang->line('liste_mat_moy_no_cal'); ?> </h3>
        <div class="vd_panel-menu">
            <div  onclick="close_list_moy_no_cal()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">
        <div style="margin:0;" class="row">
            <div class="col-md-8">
                <div style="margin-bottom:0;" class="panel widget light-widgett">
                    <div style="padding:5px 15px;" class="panel-body">
                        <table id="list_des_moyenne_no_calculer" class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="ac">#</th>
                                    <th><?php echo $this->lang->line('code'); ?></th>
                                    <th class="ac"><?php echo $this->lang->line('description'); ?></th>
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
                            <?php echo $this->lang->line('please_all_this_moy'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="formule_de_calcul" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-bookmark-o"></i> 
            </span><?php echo $this->lang->line('moy_unit_ens'); ?> </h3>
        <div class="vd_panel-menu">
            <div  onclick="close_formule()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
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
</div>
<div id="list_etudiant_moyenne" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-bell-o"></i> 
            </span><?php echo $this->lang->line('moy_unit_ens'); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div onclick="fct_para_displayer(1)" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">
        <div style="margin-left:20px;" id="para_displayer"  class="form-group">
            <div class="row">
                <div class="col-md-4">
                    <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                    <div class="controls">
                        <select onchange="moy_ue_clear_matiere_moyenne()" id="moy_ue_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                            <option></option>
                            <?php $rsfiliere->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                    <div class="controls">
                        <select onchange="moy_ue_clear_matiere_moyenne()" id="moy_ue_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                            <option></option>
                            <?php $rsniveau->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="control-label"><a onclick="moy_ue_get_liste()"  class="btn-link"><?php echo $this->lang->line("unit_ens"); ?> <i class="fa fa-search"></i></a></label>
                    <div class="controls">
                        <select onchange="moy_ue_clear_moy()" placeholder="<?php echo $this->lang->line("unit_ens"); ?>" name="moy_ue_ue" id="moy_ue_ue" class="validate[required] width-100">
                            <option></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-1">
                    <label class="control-label">.</label>
                    <div class="controls">
                        <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="get_list_moy_ue_etudiant(this)"> <i class="fa fa-check"></i> </button>
                    </div>
                </div>
            </div>
            <hr/>
        </div>
        <!-- Table -->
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

    </div>

</div>
<script type="text/javascript">
    $(document).ready(function () {

        var roleTable = $("#dt_moyenne_ue_etud, #list_des_moyenne_no_calculer, #list_des_moyenne").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 15, 20, 25, 50, 75, 100, 200],
            "sPaginationType": "full_numbers"
        });

        $("#para_displayer select").select2({allowClear: true});
    });

    function conf_generateallmoyenneue() {
        var filiere = $("#moy_ue_filiere").val(), niveau = $("#moy_ue_niveau").val();
        if (filiere > 0 && niveau > 0) {
            confirmbox('generateallmoyenneue()')
        }
    }

    function generateallmoyenneue() {
        var filiere = $("#moy_ue_filiere").val(), niveau = $("#moy_ue_niveau").val();
        closepopupform();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_ue_all",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    periode: '<?php echo $periode->id ?>',
                    annee: '<?php echo $periode->idAnnee ?>',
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

    function moy_ue_clear_moy() {
        mue_desactivate_btn();
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();
        var oTable_formule = $("#list_des_moyenne").dataTable();
        oTable_formule.fnClearTable();
    }

    function moy_ue_clear_matiere_moyenne() {
        $('#moy_ue_ue').empty();
    }

    function moy_ue_get_liste() {
        $('#moy_ue_ue').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: $("#moy_ue_filiere").val(),
                niveau: $("#moy_ue_niveau").val()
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
                    $('#moy_ue_ue').append(opt);
                }
            }
        });
    }

    function mue_desactivate_btn(me) {
        $("#btn_cancel_moyenne").addClass("hide");
        $("#btn_update_moy_final").addClass("hide");
    }


    function get_list_moy_ue_etudiant(me) {
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_moyenne").dataTable();
        oTable_formule.fnClearTable();

        var niveau = $("#moy_ue_niveau").val(),
                filiere = $("#moy_ue_filiere").val();
        if (!niveau > 0 || !filiere > 0) {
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
                    ue: $('#moy_ue_ue').val(),
                    periode: '<?php echo $periode->id ?>',
                    annee: '<?php echo $periode->idAnnee ?>',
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

                                $("#list_etudiant_moyenne").fadeOut().addClass("hide");

                                $("#btn_generate_moyenne_ue").removeClass("hide");
                                $("#btn_import_matiere_moyenne").addClass("hide");
                                $("#btn_cancel_moyenne").addClass("hide");
                                $("#btn_update_moy_final").addClass("hide");

                                $("#formule_de_calcul").fadeIn().removeClass("hide");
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


    function fct_para_displayer(option) {
        if (option == 1) {
            $("#para_displayer").fadeIn().removeClass("hide");
        } else {
            $("#para_displayer").fadeOut().addClass("hide");
        }
    }

    function close_formule() {
        $("#formule_de_calcul").fadeOut().addClass("hide");
        $("#list_etudiant_moyenne").fadeIn().removeClass("hide");

        $("#btn_generate_moyenne_ue").addClass("hide");
        $("#btn_import_matiere_moyenne").removeClass("hide");
        //$("#btn_cancel_moyenne").removeClass("hide");
        //$("#btn_update_moy_final").removeClass("hide");

    }

    function close_list_moy_no_cal() {
        $("#frm_liste_mat_moy_no_cal").fadeOut().addClass("hide");
        $("#list_etudiant_moyenne").fadeIn().removeClass("hide");

        $("#btn_generate_moyenne_ue").addClass("hide");
        $("#btn_import_matiere_moyenne").removeClass("hide");
    }

    function generate_moyenne_ue(me) {
        confirmbox("ajax_generate_moyenne_ue()");
    }

    function ajax_generate_moyenne_ue() {
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();
        var niveau = $("#moy_ue_niveau").val(),
                filiere = $("#moy_ue_filiere").val(),
                ue = $("#moy_ue_ue").val();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_ue",
                data: {
                    ue: ue,
                    filiere: filiere,
                    niveau: niveau,
                    periode: '<?php echo $periode->id ?>',
                    annee: '<?php echo $periode->idAnnee ?>',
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
                                close_formule();
                                $("#btn_cancel_moyenne").removeClass("hide");
                                $("#btn_update_moy_final").removeClass("hide");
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

    function cancel_all_moyenne_ue() {
        var niveau = $("#moy_ue_niveau").val(),
                filiere = $("#moy_ue_filiere").val(),
                ue = $("#moy_ue_ue").val();
        if (!niveau > 0 || !filiere > 0 || !ue > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        confirmbox("ajax_cancel_all_moyenne_ue()", "<?php echo $this->lang->line('cancelmoyenne_confirm_msg'); ?>");
    }

    function ajax_cancel_all_moyenne_ue() {
        close_formule();
        var oTable = $("#dt_moyenne_ue_etud").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_moyenne").dataTable();
        oTable_formule.fnClearTable();

        var niveau = $("#moy_ue_niveau").val(),
                filiere = $("#moy_ue_filiere").val(),
                ue = $("#moy_ue_ue").val();
        wait();

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/cancel_all_moyenne_ue_periodik",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    ue: ue,
                    periode: '<?php echo $periode->id ?>',
                    annee: '<?php echo $periode->idAnnee ?>',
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

    function mue_activate_or_unactivate(me) {
        //  $("#checke_all").prop("checked",false);
        var tr = $(me).parents("tr");
        if ($(me).is(":checked")) {
            var v = $(tr).find("td:eq(5)").text();
            $(tr).find("td:eq(5)").empty();
            $($(tr).find("td:eq(5)")).append('<input type="text" data-previewvalue="' + v + '" value="' + v + '" class="width-100"/>');
        } else {
            var v = $(tr).find("td:eq(5) input").attr("data-previewvalue");
            $(tr).find("td:eq(5)").empty();
            $($(tr).find("td:eq(5)")).append("<div class='ac'>" + v + "</div>");
        }
    }


    function mue_activate_or_unactivate_all(me) {
        try {
            if ($(me).is(":checked")) {
                var oTable = $("#dt_moyenne_ue_etud").DataTable();
                //oTable.page.len(1000).draw();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                    var tr = $(this).parent().parent().parent();
                    var v = $(tr).find("td:eq(4)").text();
                    if (typeof (v) != 'undefined' && v != '') {
                        $(this).prop("checked", true);

                        var v = $(tr).find("td:eq(5)").text();
                        $(tr).find("td:eq(5)").empty();
                        $($(tr).find("td:eq(5)")).append('<input type="text" data-previewvalue="' + v + '" value="' + v + '" class="width-100"/>');
                    }
                });
            } else {
                var oTable = $("#dt_moyenne_ue_etud").DataTable();
                //oTable.page.len(1000).draw();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                    var tr = $(this).parent().parent().parent();
                    var v = $(tr).find("td:eq(5) input").attr("data-previewvalue");
                    if (typeof (v) !== 'undefined') {
                        $(tr).find("td:eq(5)").empty();
                        $($(tr).find("td:eq(5)")).append("<div class='ac'>" + v + "</div>");
                        $(this).prop("checked", false);
                    }

                });
            }
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function get_moyenne_mat_period() {
        var oTable = $("#dt_moyenne_ue_etud").DataTable();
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
                var v = accounting.unformat($(tr).find("td:eq(5) input").val());

                notes += str + '{"etudiant":"' + $(this).attr("data-idetudiant") + '","ue":"' + $(this).attr("data-ue") + '","moyenne":"' + v + '"}';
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

    function update_moyenne_perio_ue() {
        var moyenne = get_moyenne_mat_period();
        if (moyenne) {
            confirmbox("ajax_update_moyenne_perio_ue()");
        }
    }

    function ajax_update_moyenne_perio_ue() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/update_moyenne_periodik_ue",
                data: {
                    periode: '<?php echo $periode->id ?>',
                    annee: '<?php echo $periode->idAnnee ?>',
                    moyenne: get_moyenne_mat_period(),
                    target: "20e43b79d8e1f2c9424239455e3aed01"
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#dt_moyenne_ue_etud").DataTable();
                        //oTable.page.len(1000).draw();
                        $(oTable.rows().nodes()).find(':checkbox').each(function () {
                            var tr = $(this).parent().parent().parent();
                            var v = accounting.formatNumber($(tr).find("td:eq(4) input").val(), 2);
                            if ($(this).is(":checked") && typeof (v) != 'undefined') {
                                $(this).prop("checked", false);
                                $(tr).find("td:eq(4)").empty();
                                $($(tr).find("td:eq(4)")).append("<div class='ac'>" + v + "</div>");

                                var v = $(tr).find("td:eq(5) input").val();
                                $(tr).find("td:eq(5)").empty();
                                $($(tr).find("td:eq(5)")).append(v);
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
