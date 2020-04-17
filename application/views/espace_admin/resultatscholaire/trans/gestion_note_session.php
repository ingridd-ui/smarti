<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestionnote'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_movement_stock" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('notesession'); ?>
    </h1>
    <form class="form-horizontal" id="form_note_ses" name="form_note_ses">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_note_session')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label class="col-md-2 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-md-10 controls">
                                <select onchange="clear_etud_ue_mat()" id="note_ses_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-md-10 controls">
                                <select onchange="clear_etud_ue_mat()" id="note_ses_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label"><a onclick="note_ses_get_ue_mat()" class="btn-link"><?php echo $this->lang->line('ue'); ?> <i class="fa fa-search"></i></a></label>
                            <div class="col-md-10 controls">
                                <select onchange="note_ses_filter_mat()" id="note_ses_ue" name="ue" placeholder="<?php echo $this->lang->line("unit_enseig"); ?>" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label"><?php echo $this->lang->line('matiere'); ?></label>
                            <div class="col-md-10 controls">
                                <select onchange="clear_dt_etudiant()" id="note_ses_matiere" name="matiere" placeholder="<?php echo $this->lang->line("matiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label"><input checked value="1" id="ck_option_filter" onchange="clear_dt_etudiant()" type="checkbox"  /></label>
                            <div class="col-md-10 controls">
                                <?php echo $this->lang->line('display_only_student_fail'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="col-md-8 control-label"><?php echo $this->lang->line('min_moy_ue'); ?></label>
                            <div class="col-md-4 controls">
                                <input id="note_ses_min_moy_ue" type="text" value="<?php echo $moyenne; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-8 control-label"><?php echo $this->lang->line('min_moy_mat'); ?></label>
                            <div class="col-md-4 controls">
                                <input id="note_ses_min_moy_mat" type="text" value="<?php echo $moyenne; ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><span onclick="note_ses_get_etudiant()" class="btn-link"><i class="fa fa-search"></i> <?php echo $this->lang->line('list_etudiant'); ?> </span></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div onclick="note_ses_get_etudiant()" class="menu entypo-icon"> <i class="fa fa-search"></i></div>
                    <div onclick="display_tr_add_stock()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block; padding: 10px 0;">
                <table id="dt_note_ses_liste_etudiant" class="table table-hover">
                    <thead>
                        <tr>
                            <th><?php echo $this->lang->line('matricule'); ?></th>
                            <th><?php echo $this->lang->line('nompren'); ?></th>
                            <th><?php echo $this->lang->line('moyue'); ?></th>
                            <th  class="ac"><?php echo $this->lang->line('note1'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('note2'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('notefinale'); ?></th>
                            <th style="width:20px;"  class="ac"><input onchange="note_ses_activate_or_unactivate_all(this)" type="checkbox" /></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div class="panel-footer ar">
                    <button type="button" onclick="conf_cancel_note_session()" class="btn btn-warning fl"><?php echo $this->lang->line('annulersession'); ?></button>
                    <button type="button" onclick="conf_save_note_session()" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
                </div>
            </div>
        </div>
    </form>
</div> <!-- Main content end -->

<style type="text/css">
    .vd_content-section .row {
        margin-bottom: 5px;
    }
    .list-group-item .form-group{
        margin-bottom: 0;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $("#form_note_ses select").select2({allowClear: true});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        var roleTable = $("#dt_note_ses_liste_etudiant").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 50,
            "aLengthMenu": [50, 1000]
        });
    });

    function clear_etud_ue_mat() {
        var oTable = $("#dt_note_ses_liste_etudiant").dataTable();
        oTable.fnClearTable();
        $('#note_ses_matiere, #note_ses_ue').select2('val', '').empty();
    }

    function note_ses_filter_mat() {
        var ue = $('#note_ses_ue').val();
        if (!ue > 0) {
            return 0;
        }
        $('#note_ses_matiere option').each2(function () {
            if ($(this).attr('data-ue') == ue) {
                $(this).removeClass('hide');
            } else {
                $(this).addClass('hide');
            }
        });
    }

    function note_ses_get_ue_mat() {
        $('#note_ses_matiere, #note_ses_ue').select2('val', '').empty();
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    filiere: $('#note_ses_filiere').val(),
                    niveau: $('#note_ses_niveau').val(),
                    annee: '<?php echo $currentPeriode->idAnnee ?>'
                },
                url: "<?php echo base_url() ?>resultatscholaire/get_matiere_and_ue",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        var n = result.matiere.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option data-ue="' + result.matiere[i].idUe + '"   value="' + result.matiere[i].id + '">' + result.matiere[i].code + ' | ' + result.matiere[i].description + '</option>';
                        }
                        $('#note_ses_matiere').append(opt);

                        var n = result.ue.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option value="' + result.ue[i].id + '">' + result.ue[i].description + '</option>';
                        }
                        $('#note_ses_ue').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    function clear_dt_etudiant() {
        var oTable = $("#dt_note_ses_liste_etudiant").dataTable();
        oTable.fnClearTable();
    }

    function note_ses_get_etudiant() {
        var oTable = $("#dt_note_ses_liste_etudiant").dataTable();
        oTable.fnClearTable();
        try {
            var filiere = $("#note_ses_filiere").val(),
                    niveau = $("#note_ses_niveau").val(),
                    matiere = $("#note_ses_matiere").val(),
                    ue = $("#note_ses_ue").val(),
                    min_moy_ue = $("#note_ses_min_moy_ue").val(),
                    min_moy_mat = $("#note_ses_min_moy_mat").val();
            if (!filiere > 0 || !niveau > 0 || !matiere > 0 || !ue > 0) {
                return 0;
            }
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/ue_get_etudiant_session",
                type: "post",
                data: {
                    annee: '<?php echo $currentPeriode->idAnnee ?>',
                    periode: '<?php echo $currentPeriode->id ?>',
                    filiere: filiere,
                    niveau: niveau,
                    matiere: matiere,
                    ue: ue,
                    min_moy_ue: min_moy_ue,
                    min_moy_mat: min_moy_mat,
                    option: ($('#ck_option_filter').is(':checked') == true) ? 1 : 0
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            var oTable = $("#dt_note_ses_liste_etudiant").dataTable();
                            for (i = 0; i < n; i++) {
                                var editable = (result.records[i].isUpdateable == '0') ? '' : '<input data-etudiant="' + result.records[i].idEtudiant + '" onchange="note_ses_activate_or_unactivate(this)" type="checkbox" />';
                                var a = oTable.fnAddData([
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td><div class="ac width-100">' + result.records[i].moy_ue + '</div></td>',
                                    '<td><input disabled type="text" class="note1 ac" value="' + result.records[i].note1 + '"/></td>',
                                    '<td><input onkeyup="determine_note_final(this)" disabled type="text" data-value="' + result.records[i].note2 + '" onblur="validate_note(this)" class="note2 ac validate[custom[number]" value="' + result.records[i].note2 + '"/></td>',
                                    '<td><input disabled type="text" class="moyfinale ac" value="' + result.records[i].moy_finale + '"/></td>',
                                    '<td><div class="ac width-100">' + editable + '</div></td>'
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

    function note_ses_activate_or_unactivate(me) {
        //  $("#checke_all").prop("checked",false);
        var tr = $(me).parents('tr');
        if ($(me).is(":checked")) {
            $(tr).find(".note2").prop('disabled', false);
            determine_note_final(me);
        } else {
            $(tr).find(".note2").prop('disabled', true).val($(tr).find(".note2").attr('data-value'));
            determine_note_final(me);
        }
    }

    function note_ses_activate_or_unactivate_all(me) {
        try {
            if ($(me).is(":checked")) {
                var oTable = $("#dt_note_ses_liste_etudiant").DataTable();
                //oTable.page.len(1000).draw();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                    var tr = $(this).parents('tr');
                    var v = $(tr).find(".note2").prop('disabled', false);
                    $(this).prop('checked', true);
                    determine_note_final(this);
                });
            } else {
                var oTable = $("#dt_note_ses_liste_etudiant").DataTable();
                //oTable.page.len(1000).draw();
                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                    var tr = $(this).parents('tr');
                    var v = $(tr).find(".note2").prop('disabled', true).val($(tr).find(".note2").attr('data-value'));
                    $(this).prop('checked', false);
                    determine_note_final(this);
                });
            }
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function determine_note_final(me) {
        var tr = $(me).parents('tr');
        note1 = $(tr).find('.note1').val()*1;
        note2 = $(tr).find('.note2').val()*1;
        if (note1 > note2) {
            $(tr).find('.moyfinale').val($(tr).find('.note1').val());
        } else {
            $(tr).find('.moyfinale').val($(tr).find('.note2').val());
        }
    }

    function note_session_get_etudiant() {
        var note = '[', firstime = true;
        var oTable = $("#dt_note_ses_liste_etudiant").DataTable();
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
                var tr = $(this).parents('tr');
                var etudiant = $(this).attr('data-etudiant');
                var note1 = $(tr).find('.note1').val();
                var note2 = $(tr).find('.note2').val();
                var noteFinal = $(tr).find('.moyfinale').val();
                note += str + '{"etudiant":"' + etudiant + '","note1":"' + note1 + '","note2":"' + note2 + '","notefinale":"' + noteFinal + '"}';
            }
        });
        note +=']';
        return note;
    }

    function conf_save_note_session() {
        confirmbox('save_note_session()');
    }
    
    function save_note_session() {
        try {
            var matiere = $("#note_ses_matiere").val();
            if (!matiere > 0) {
                return 0;
            }
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/note_session_save",
                type: "post",
                data: {
                    annee: '<?php echo $currentPeriode->idAnnee ?>',
                    periode: '<?php echo $currentPeriode->id ?>',
                    filiere: $("#note_ses_filiere").val(),
                    niveau: $("#note_ses_niveau").val(),
                    matiere: matiere,
                    etudiant: note_session_get_etudiant()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_note_session')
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
    
    function validate_note(me) {
        note = $(me).validationEngine("validate");
        if (!note) {
            $(me).focus();
            return false;
        } else {
            return true;
        }
    }
    
    function conf_cancel_note_session() {
        confirmbox('cancel_note_session()');
    }
    
    function cancel_note_session() {
        try {
            var matiere = $("#note_ses_matiere").val();
            if (!matiere > 0) {
                return 0;
            }
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/note_session_cancel",
                type: "post",
                data: {
                    annee: '<?php echo $currentPeriode->idAnnee ?>',
                    matiere: matiere,
                    etudiant: note_session_get_etudiant()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_note_session')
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


</script>



