<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestexam'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestionnote'); ?></li>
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
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_note')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="display_para()" class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="padding-top:10px;" class="row">
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("filiere"); ?></label>
                <div class="controls">
                    <select onchange="note_filter_examen()" id="note_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <label class="control-label"><?php echo $this->lang->line("niveau"); ?></label>
                <div class="controls">
                    <select onchange="note_filter_examen()" id="note_niveau" class="width-100" placeholder="<?php echo $this->lang->line('niveau'); ?>">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><?php echo $this->lang->line("examen"); ?></label>
                <div class="controls">
                    <select onchange="execute_btn_save_control(this)" id="note_examen" name="examen" placeholder="<?php echo $this->lang->line("examen"); ?>" class="validate[required] width-100">
                        <option></option>
                        <?php $rsexamen->getSelectOption("code", FALSE, array('idFiliere', 'idNiveau', 'calculMoyexam')); ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="control-label"><a onclick="note_get_liste_matiere()" class="btn-link"><?php echo $this->lang->line("matiere"); ?> <i class="fa fa-search"></i></a></label>
                <div class="controls">
                    <select onchange="note_clear_dt_not_exam()" placeholder="<?php echo $this->lang->line("matiere"); ?>" name="note_matiere" id="note_matiere" class="validate[required] width-100">
                        <option></option>
                    </select>
                </div>
            </div>
            <div class="col-md-1">
                <label class="control-label">.</label>
                <div class="controls">
                    <button class="btn btn-primary btn-sm" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="examen_get_note(this)"> <i class="fa fa-check"></i> </button>
                </div>
            </div>
        </div>
        <hr/>
        <div class="table-responsive panel widget light-widget panel-bd-top">
            <table class="table table-hover" id="dt_not_exam">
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
        <button id="btn_examen_conf_update_notes" onclick="examen_conf_update_notes(this)" class="btn btn-sm btn-primary"> <i class="fa fa-floppy-o"></i> <?php echo $this->lang->line('save'); ?></button>
    </div>
</div> <!-- Main content end -->
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_not_exam").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
                "iDisplayLength": 100000,
                "aLengthMenu": [100000]
            });

            $("#note_filiere, #note_niveau, #note_matiere, #note_examen").select2({allowClear: true});
            clear_select2error();

        }
    });
    skipreadyfunction = true;
    
    function execute_btn_save_control(){
        if($('#note_examen option:selected').attr('data-calculMoyexam')=='1'){
            $('#btn_examen_conf_update_notes').prop('disabled',true);
        }else{
            $('#btn_examen_conf_update_notes').prop('disabled',false);
        }
    }
    
    function note_filter_examen() {
        var filiere = $("#note_filiere").val(), niveau = $("#note_niveau").val();
        $('#note_matiere').empty();
        if (filiere > 0 && niveau > 0) {
            $("#note_examen option").each(function () {
                if ($(this).attr("data-idFiliere") == filiere && $(this).attr("data-idNiveau") == niveau) {
                    $(this).removeClass("hide");
                } else {
                    $(this).addClass("hide");
                }
            });
        } else {
            if (filiere > 0) {
                $("#note_examen option").each(function () {
                    if ($(this).attr("data-idFiliere") !== filiere) {
                        $(this).addClass("hide");
                    } else {
                        $(this).removeClass("hide");
                    }
                });
            } else {
                if (niveau > 0) {
                    $("#note_examen option").each(function () {
                        if ($(this).attr("data-idNiveau") !== niveau) {
                            $(this).addClass("hide");
                        } else {
                            $(this).removeClass("hide");
                        }
                    });
                } else {
                    $("#note_examen option").removeClass('hide');
                }
            }
        }
    }

    function note_get_liste_matiere() {
        $('#note_matiere').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                id: $("#note_examen").val()
            },
            url: "<?php echo base_url() ?>resultatscholaire/examen_get_matiere",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option  value="' + result.records[i].id + '">' + result.records[i].matiere + '</option>';
                    }
                    $('#note_matiere').append(opt);
                }
            }
        });
    }

    function note_clear_dt_not_exam() {
        var oTable = $("#dt_not_exam").dataTable();
        oTable.fnClearTable();
    }



    function examen_get_note(me) {
        try {
            var exam = $("#note_examen").val(), matiere = $("#note_matiere").val();
            if (!exam > 0 || !matiere > 0) {
                return 0;
            }
            wait();
            var oTable = $("#dt_not_exam").dataTable();
            oTable.fnClearTable();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/examen_get_note_normal",
                type: "post",
                data: {
                    annee: '<?php echo $annee->id ?>',
                    matiere: $("#note_matiere").val(),
                    examen: $("#note_examen").val(),
                    filiere: $("#note_filiere").val(),
                    niveau: $("#note_niveau").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0, disable_ck = '';
                            var isUpdateable = $("#note_examen option:selected").attr("data-calculMoyexam");
                            if (isUpdateable == '1') {
                                disable_ck = 'disabled';
                            }
                            for (i = 0; i < n; i++) {
                                var v = (result.records[i].note == null) ? '' : result.records[i].note;
                                v = (isUpdateable == '1') ? v : '<input data-etudiant="' + result.records[i].idEtudiant + '" data-matiere="' + result.records[i].idMatiere + '" onblur="validate_note(this)" type="text" data-previewvalue="' + v + '" value="' + v + '" class="note ac width-100  validate[custom[number]]"/>';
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

    function ex_get_note() {
        var oTable = $("#dt_not_exam").DataTable();
        //oTable.page.len(1000).draw();
        var firstime = true, notes = '[';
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
            notes += str + '{"idEtudiant":"' + idEtudiant + '","note":"' + v + '"}';
        });
        notes += ']';
        if (!firstime) {
            return notes;
        } else {
            notify("<?php echo $this->lang->line('nonenoteselected'); ?>", null, "warning");
            return false;
        }
    }

    function examen_conf_update_notes() {
        var note = ex_get_note();
        if (note) {
            confirmbox("ajax_update_notes()");
        }
    }

    function ajax_update_notes() {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/examen_update_notes",
                data: {
                    matiere: $("#note_matiere").val(),
                    examen: $("#note_examen").val(),
                    notes: ex_get_note(),
                    target: "20e43b79d8e1f2c9424239455e3aed01"
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_note');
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

</script>

