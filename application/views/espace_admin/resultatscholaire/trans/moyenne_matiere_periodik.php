<div id="formule_de_calcul" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-bookmark-o"></i> 
            </span><?php echo $this->lang->line('generatemoy'); ?> 
        </h3>
        <div class="vd_panel-menu">
            <div  onclick="close_formule()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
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
</div>
<div id="list_etudiant_moyenne" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-bell-o"></i> 
            </span><?php echo $this->lang->line('moyennparmatiere'); ?></h3>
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
                        <select onchange="moy_perio_clear_matiere_evaluation()" id="moy_perio_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                            <option></option>
                            <?php $rsfiliere->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                    <div class="controls">
                        <select onchange="mp_filter_periode()" id="moy_perio_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                            <option></option>
                            <?php $rsniveau->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="control-label"><a onclick="moy_perio_get_liste_matiere()" class="btn-link"><?php echo $this->lang->line("matiere"); ?> <i class="fa fa-search"></i></a></label>
                    <div class="controls">
                        <select onchange="moy_perio_clear_moy()" placeholder="<?php echo $this->lang->line("matiere"); ?>" name="moy_perio_matiere" id="moy_perio_matiere" class="validate[required] width-100">
                            <option></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-1">
                    <label class="control-label">.</label>
                    <div class="controls">
                        <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="get_list_moyenne_etudiant(this)"> <i class="fa fa-check"></i> </button>
                    </div>
                </div>
            </div>
            <hr/>
        </div>
        <!-- Table -->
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
            <tbody>
            </tbody>
        </table>
    </div>

</div>

<form style="display:none;" id="frm_import_data_mmp"  name="frm_import_data_mmp">
    <input name="matiere" id="mmp_import_matiere" />
    <input name="annee" value="<?php echo $periode->idAnnee ?>" id="mmp_import_annee" />
    <input name="periode" value="<?php echo $periode->id ?>" id="mmp_import_periode" />
    <input name="filiere" id="mmp_import_filiere" />
    <input name="niveau" id="mmp_import_niveau" />
    <input  onchange="conf_import_data_mmp(this)" type="file" accept=".xls"  name="import_data_moyenne" id="mmp_import_data_moyenne"/>
</form>
<script type="text/javascript">
    $(document).ready(function () {

        var roleTable = $("#list_moyenne_etudiant_mat").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 15, 20, 25, 50, 75, 100, 200],
            "sPaginationType": "full_numbers"
        });

        var roleTable_ev = $("#list_des_evaluation").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 15, 20],
            "sPaginationType": "full_numbers", "aoColumns": [
                null,
                null,
                null
            ]
        });

        $("#para_displayer select").select2({allowClear: true});


    });

    function conf_generateallmoyennedis() {
        var filiere = $("#moy_perio_filiere").val(), niveau = $("#moy_perio_niveau").val();
        if (filiere > 0 && niveau > 0) {
            confirmbox('generateallmoyennedis()');
        }
    }

    function generateallmoyennedis() {
        var filiere = $("#moy_perio_filiere").val(), niveau = $("#moy_perio_niveau").val();
        closepopupform();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: filiere,
                niveau: niveau,
                periode: '<?php echo $periode->id ?>',
                annee: '<?php echo $periode->idAnnee ?>',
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

    function moy_perio_clear_moy() {
        var oTable = $("#list_moyenne_etudiant_mat").dataTable();
        oTable.fnClearTable();
        var oTable_formule = $("#list_des_evaluation").dataTable();
        oTable_formule.fnClearTable();
    }

    function moy_perio_clear_matiere_evaluation() {
        $('#moy_perio_matiere').empty();
    }

    function moy_perio_get_liste_matiere() {
        $('#moy_perio_matiere').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: $("#moy_perio_filiere").val(),
                niveau: $("#moy_perio_niveau").val()
            },
            url: "<?php echo base_url() ?>resultatscholaire/matiere_get_by_niv_filiere",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option data-code="' + result.records[i].code + '"  value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                    }
                    $('#moy_perio_matiere').append(opt);
                }
            }
        });
    }

    function mmp_desactivate_btn(me) {
        $("#btn_cancel_moyenne").addClass("hide");
        $("#btn_update_moy_final").addClass("hide");
    }


    function get_list_moyenne_etudiant(me) {
        var oTable = $("#list_moyenne_etudiant_mat").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_evaluation").dataTable();
        oTable_formule.fnClearTable();

        var niveau = $("#moy_perio_niveau").val(),
                filiere = $("#moy_perio_filiere").val(),
                matiere = $("#moy_perio_matiere").val();
        if (!niveau > 0 || !filiere > 0 || !matiere > 0) {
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
                                $("#list_etudiant_moyenne").fadeOut().addClass("hide");
                                $("#btn_generate_moyenne_matiere").removeClass("hide");
                                $("#btn_import_matiere_moyenne").addClass("hide");
                                $("#btn_cancel_moyenne").addClass("hide");
                                $("#btn_update_moy_final").addClass("hide");
                                $("#formule_de_calcul").fadeIn().removeClass("hide");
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

        $("#btn_generate_moyenne_matiere").addClass("hide");
        $("#btn_import_matiere_moyenne").removeClass("hide");
        //$("#btn_cancel_moyenne").removeClass("hide");
        //$("#btn_update_moy_final").removeClass("hide");

    }

    function generate_moyenne_matiere(me) {
        confirmbox("ajax_generate_moyenne_matiere()");
    }

    function ajax_generate_moyenne_matiere() {
        var oTable = $("#list_moyenne_etudiant_mat").dataTable();
        oTable.fnClearTable();
        var niveau = $("#moy_perio_niveau").val(),
                filiere = $("#moy_perio_filiere").val(),
                matiere = $("#moy_perio_matiere").val();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/generate_moyenne_matiere",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    matiere: matiere,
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

    function cancel_all_moyenne() {
        var niveau = $("#moy_perio_niveau").val(),
                filiere = $("#moy_perio_filiere").val(),
                matiere = $("#moy_perio_matiere").val();
        if (!niveau > 0 || !filiere > 0 || !matiere > 0) {
            notify("<?php echo $this->lang->line('selectfilmatniv'); ?>", null, "warning");
            return 0;
        }
        confirmbox("ajax_cancel_all_moyenne()", "<?php echo $this->lang->line('cancelmoyenne_confirm_msg'); ?>");
    }

    function ajax_cancel_all_moyenne() {
        close_formule();
        var oTable = $("#list_moyenne_etudiant_mat").dataTable();
        oTable.fnClearTable();

        var oTable_formule = $("#list_des_evaluation").dataTable();
        oTable_formule.fnClearTable();

        var niveau = $("#moy_perio_niveau").val(),
                filiere = $("#moy_perio_filiere").val(),
                matiere = $("#moy_perio_matiere").val();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/cancel_all_moyenne_periodik",
                data: {
                    filiere: filiere,
                    niveau: niveau,
                    matiere: matiere,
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



    function mpm_activate_or_unactivate(me) {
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


    function mpm_activate_or_unactivate_all(me) {
        try {
            if ($(me).is(":checked")) {
                var oTable = $("#list_moyenne_etudiant_mat").DataTable();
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
                var oTable = $("#list_moyenne_etudiant_mat").DataTable();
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
        var oTable = $("#list_moyenne_etudiant_mat").DataTable();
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

                notes += str + '{"etudiant":"' + $(this).attr("data-idetudiant") + '","matiere":"' + $(this).attr("data-matiere") + '","moyenne":"' + v + '"}';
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

    function update_moyenne_perio_mat() {
        var moyenne = get_moyenne_mat_period();
        if (moyenne) {
            confirmbox("ajax_update_moyenne_perio_mat()");
        }
    }

    function ajax_update_moyenne_perio_mat() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/update_moyenne_periodik_matiere",
                data: {
                    annee: '<?php echo $periode->idAnnee ?>',
                    moyenne: get_moyenne_mat_period(),
                    target: "20e43b79d8e1f2c9424239455e3aed01"
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#list_moyenne_etudiant_mat").DataTable();
                        //oTable.page.len(1000).draw();
                        $(oTable.rows().nodes()).find(':checkbox').each(function () {
                            var tr = $(this).parent().parent().parent();
                            var v = accounting.formatNumber($(tr).find("td:eq(5) input").val(), 2);
                            if ($(this).is(":checked") && typeof (v) != 'undefined') {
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

    function download_template_mmp() {
        var niveau = $("#moy_perio_niveau").val(), filiere = $("#moy_perio_filiere").val(), matiere = $("#moy_perio_matiere").val();
        if (!niveau > 0 || !filiere > 0 || !matiere > 0) {
            return 0;
        }
        window.location = "<?php echo base_url(); ?>resultatscholaire/dowload_template_by_filiere_niveau/" + filiere + "/" + niveau + '/' + matiere;
    }

    function mmp_import_select_file() {
        var oTable_formule = $("#list_moyenne_etudiant_mat").dataTable();
        oTable_formule.fnClearTable();

        var niveau = $("#moy_perio_niveau").val(), filiere = $("#moy_perio_filiere").val(), matiere = $("#moy_perio_matiere").val();
        if (!niveau > 0 || !filiere > 0 || !matiere > 0) {
            return 0;
        }
        $('#mmp_import_data_moyenne').trigger('click');
    }

    function conf_import_data_mmp() {
        confirmbox("ajax_import_data_mmp()");
    }

    function ajax_import_data_mmp() {
        try {
            $("#mmp_import_matiere").val($("#moy_perio_matiere").val());
            $("#mmp_import_niveau").val($("#moy_perio_niveau").val());
            $("#mmp_import_filiere").val($("#moy_perio_filiere").val());
            var avatarForm = $("#frm_import_data_mmp"),
                    myform = new FormData(avatarForm[0]);
            if (!!window.FormData) {
                $.ajax({
                    url: "<?php echo base_url(); ?>resultatscholaire/import_data_mmp",
                    type: "post",
                    data: myform,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        result = isjson(data);
                        if (result) {
                            if ($.trim(result.status) == "success") {
                                var oTable = $("#list_moyenne_etudiant_mat").dataTable();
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
                                $("#btn_update_moy_final").removeClass("hide");
                            } else {
                                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                        }
                    }
                });
            } else {
                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
            }
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }

</script>
