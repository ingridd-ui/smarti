<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestionnote'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="gestion_note_content" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('gestionnote'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('saisiesnote'); ?>
                <i class="fa fa-hand-o-right"></i> <span id="display_note_code">...</span>
            </h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_note')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="padding-top:10px;" class="row">
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                <div class="controls">
                    <select onchange="note_clear_matiere_evaluation()" id="note_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                <div class="controls">
                    <select onchange="filter_periode()" id="note_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("periode"); ?></label>
                <div class="controls">
                    <select onchange="note_get_liste_matiere()" id="note_periode" class="width-100" placeholder="<?php echo $this->lang->line('periode'); ?>">
                        <option></option>
                        <?php $rsperiode->getSelectOption("description", FALSE, array('idNiveau')); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><a onclick="note_get_liste_matiere()" class="btn-link"><?php echo $this->lang->line("matiere"); ?> <i class="fa fa-search"></i></a></label>
                <div class="controls">
                    <select onchange="note_filter_evaluation()" placeholder="<?php echo $this->lang->line("matiere"); ?>" name="note_matiere" id="note_matiere" class="validate[required] width-100">
                        <option></option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("evaluation"); ?></label>
                <div class="controls">
                    <select id="note_evaluation" name="note_evaluation" placeholder="<?php echo $this->lang->line("evaluation"); ?>" class="validate[required] width-100">
                        <option></option>
                    </select>
                </div>
            </div>
            <div class="col-sm-1">
                <label class="control-label">.</label>
                <div class="controls">
                    <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="note_get_etudiant_list(this)"> <i class="fa fa-check"></i> </button>
                </div>
            </div>
        </div>
        <hr/>
        <div class="table-responsive panel widget light-widget panel-bd-top">
            <table class="table table-hover" id="recordset_etudiant">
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
                            <?php echo $this->lang->line('absjustifier'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('note'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-footer ar">
        <!-- Single button -->
        <div class="btn-group">
            <button disabled type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-file-excel-o"></i> <?php echo $this->lang->line('importation'); ?>  <span class="caret"></span>
            </button>
            <ul class="dropdown-menu" role="menu">
                <li><a onclick="import_select_file()" href="javascript:"><i class="fa fa-upload"></i> <?php echo $this->lang->line('importer'); ?></a></li>
                <li class="divider"></li>
                <li><a onclick="download_template_note()" href="javascript:"><i class="fa fa-download"></i> <?php echo $this->lang->line('template'); ?></a></li>
            </ul>
        </div>
        <button id="btn_para_new_record_01" onclick="update_notes(this)" class="btn btn-sm btn-primary"> <i class="fa fa-floppy-o"></i> <?php echo $this->lang->line('save'); ?></button>
    </div>
</div> <!-- Main content end -->
<form style="display:none;" id="frm_import_data_note"  name="frm_import_data_note">
    <input name="annee" id="import_annee" value="<?php echo $idAnnee; ?>" />
    <input name="matiere" id="import_matiere" />
    <input name="evaluation" id="import_evaluation" />
    <input name="filiere" id="import_filiere" />
    <input name="niveau" id="import_niveau" />
    <input  onchange="conf_import_data_note(this)" type="file" accept=".xls"  name="import_data_note" id="import_data_note"/>
</form>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#recordset_etudiant").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
                "iDisplayLength": 100000,
                "aLengthMenu": [100000]
            });

            $("#gestion_note_content select").select2({allowClear: true});
            clear_select2error();
        }
    });
    skipreadyfunction = true;
    
    function filter_periode(){
        var niveau = $('#note_niveau').val();
        $('#note_periode option').each(function(){
            if($(this).attr('data-idNiveau') == niveau ){
                $(this).removeClass('hide');
            }else{
                $(this).addClass('hide');
            }
        });
        note_clear_matiere_evaluation();
    }

    function note_get_liste_matiere() {
        note_clear_matiere_evaluation();
        $('#note_matiere, #note_evaluation').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: $("#note_filiere").val(),
                niveau: $("#note_niveau").val(),
                periode: $('#note_periode').val()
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
                    $('#note_matiere').append(opt);

                    var n = result.evaluation.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option data-isUpdateable="' + result.evaluation[i].isUpdateable + '" data-matiere="' + result.evaluation[i].idMatiere + '"  value="' + result.evaluation[i].id + '">' + result.evaluation[i].code + '</option>';
                    }
                    $('#note_evaluation').append(opt);
                }
            }
        });
    }

    function note_clear_matiere_evaluation() {
        $('#note_matiere, #note_evaluation').empty();
    }

    function note_filter_evaluation() {
        var matiere = $("#note_matiere").val();
        if (matiere > 0) {
            $("#note_evaluation option").each(function () {
                if ($(this).attr("data-matiere") !== matiere) {
                    $(this).addClass("hide");
                } else {
                    $(this).removeClass("hide");
                }
            });
            return 1;
        }
    }


    function note_get_etudiant_list(me) {
        try {
            $("#display_note_code").text($("#note_evaluation option:selected").text());
            wait();
            var oTable = $("#recordset_etudiant").dataTable();
            oTable.fnClearTable();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/saisie_note_get_list_etudiant",
                type: "post",
                data: {
                    idAnnee: '<?php echo $idAnnee; ?>',
                    evaluation: $("#note_evaluation").val(),
                    filiere: $("#note_filiere").val(),
                    niveau: $("#note_niveau").val(),
                    matiere: $("#note_matiere").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0, disable_ck = '';
                            var isUpdateable = $("#note_evaluation option:selected").attr("data-isUpdateable");
                            if (isUpdateable == '0') {
                                disable_ck = 'disabled';
                            }
                            for (i = 0; i < n; i++) {
                                var v = (result.records[i].note == null) ? '' : result.records[i].note;
                                v = (isUpdateable == '0') ? v : '<input data-etudiant="' + result.records[i].idEtudiant + '" data-evaluation="' + result.records[i].idEvaluation + '" onblur="validate_note(this)" type="text" data-previewvalue="' + v + '" value="' + v + '" class="note ac width-100 validate[custom[number]]"/>';
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td><div class="ac width-100"><input ' + disable_ck + ' onchange="ck_abs_justifier(this)" type="checkbox" class="abs"  ' + ((result.records[i].note == null) ? 'checked' : '') + ' /></div></td>',
                                    '<td><div class="ac width-100">' + v + '</div></td>'
                                ]);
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
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }

    function ck_abs_justifier(me) {
        if ($(me).is(':checked')) {
            $(me).parents('tr').find('.note').val('');
        } else {
            $(me).parents('tr').find('.note').val($(me).parents('tr').find('.note').attr('data-previewvalue'));
        }
    }

    function validate_note(me) {
        note = $(me).validationEngine("validate");
        if (!note) {
            $(me).focus();
            return false;
        } else {
            return true;
        }
    }

    function display_para() {
        $("#__para").fadeIn().removeClass("hide");
    }

    function get_note() {
        var oTable = $("#recordset_etudiant").DataTable();
        //oTable.page.len(1000).draw();
        var firstime = true, notes = '{"rs":[';
        $(oTable.rows().nodes()).find('.note').each(function () {
            var str = '';
            if (firstime) {
                firstime = false;
                str = ''
            } else {
                firstime = false;
                str = ','
            }
            var tr = $(this).parents('tr');
            var v = $(this).val();
            if ($(tr).find('.abs').is(':checked')) {
                v = 'null';
            }
            var idEtudiant = $(this).attr("data-etudiant");
            var idEvaluation = $(this).attr("data-evaluation");
            notes += str + '{"idEtudiant":"' + idEtudiant + '","idEvaluation":"' + idEvaluation + '","note":"' + v + '"}';
        });
        notes += ']}';
        if (!firstime) {
            return notes;
        } else {
            notify("<?php echo $this->lang->line('nonenoteselected'); ?>", null, "warning");
            return false;
        }
    }

    function update_notes() {
        var note = get_note();
        if (note) {
            confirmbox("ajax_update_notes()");
        }
    }

    function ajax_update_notes() {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/update_notes",
                data: {
                    notes: get_note(),
                    target: "20e43b79d8e1f2c9424239455e3aed01"
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#recordset_etudiant").DataTable();
                        //oTable.page.len(1000).draw();
                        $(oTable.rows().nodes()).find(':checkbox').each(function () {
                            var tr = $(this).parent().parent().parent();
                            var v = accounting.formatNumber($(tr).find("td:eq(4) input").val(), 2);
                            if ($(this).is(":checked") && typeof (v) != 'undefined') {
                                $(this).prop("checked", false);
                                $(tr).find("td:eq(4)").empty();
                                $($(tr).find("td:eq(4)")).append("<div class='ac'>" + v + "</div>");
                            }
                        });
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify(err, null, "error");
        }
    }


    function download_template_note() {
        if ($("#classe_list").val() == "") {
            notify("<?php echo $this->lang->line('noneclasseselected'); ?>", null, "warning");
            return 0;
        }
        window.location = "<?php echo base_url(); ?>resultatscholaire/dowload_template_by_filiere_niveau/" + $("#note_filiere").val() + "/" + $("#note_niveau").val() + '/' + $("#note_matiere").val();
    }

    function import_select_file() {
        if ($("#note_evaluation").val() == "") {
            notify("<?php echo $this->lang->line('please_select_ev'); ?>", null, "warning");
            return 0;
        }
        $('#import_data_note').trigger('click');
    }

    function conf_import_data_note() {
        confirmbox("ajax_import_data_note()");
    }

//    function ajax_import_data_note() {
//        try {
//
//            $("#__para").fadeOut().addClass("hide");
//            $("#display_note_code").text($("#note_evaluation option:selected").attr("data-code"));
//
//            var oTable = $("#recordset_etudiant").dataTable();
//            oTable.fnClearTable();
//            $("#import_filiere").val($("#note_filiere").val());
//            $("#import_niveau").val($("#note_niveau").val());
//            $("#import_evaluation").val($("#note_evaluation").val());
//            $("#import_matiere").val($("#note_matiere").val());
//            var avatarForm = $("#frm_import_data_note"),
//                    myform = new FormData(avatarForm[0]);
//            wait();
//            if (!!window.FormData) {
//                $.ajax({
//                    url: "<?php echo base_url(); ?>resultatscholaire/import_data_note",
//                    type: "post",
//                    data: myform,
//                    processData: false,
//                    contentType: false,
//                    success: function (data) {
//                        unwait();
//                        result = isjson(data);
//                        if (result) {
//                            if ($.trim(result.status) == "success") {
//                                var n = result.records.length, i = 0;
//                                var isUpdateable = $("#note_evaluation option:selected").attr("data-isUpdateable");
//                                if (isUpdateable == '0') {
//                                    notify("<?php echo $this->lang->line('note_not_editable_unless'); ?>", null, "info");
//                                }
//                                for (i = 0; i < n; i++) {
//                                    var editable = (isUpdateable == '0') ? '' : '<input checked data-etudiant="' + result.records[i].idEtudiant + '" data-evaluation="' + result.records[i].idEvaluation + '" onclick="activate_or_unactivate(this)" type="checkbox">';
//                                    var a = oTable.fnAddData([
//                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
//                                        '<td>' + result.records[i].matricule + '</td>',
//                                        '<td>' + result.records[i].nompren + '</td>',
//                                        '<td>' + result.records[i].tel + '</td>',
//                                        '<td><div class="ac width-100"><input type="text" value="' + accounting.formatNumber(number_pre_acct_format(result.records[i].note), 2) + '" /></div></td>',
//                                        '<td><div class="ac width-100">' + editable + '</div></td>'
//                                    ]);
//                                }
//                            } else {
//                                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
//                            }
//                        } else {
//                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
//                        }
//                    }
//                });
//            } else {
//                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
//            }
//        } catch (err) {
//            unwait();
//            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
//        }
//    }
</script>

