<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('evaluation'); ?></h3>
    </div>
    <form id="frm_new_evaluation"  role="form" action="#" class="form-horizontal">
        <input onchange="setFile()" style="display: none"  class="avatar-input" id="__avatarInput" name="avatar_file" type="file">
        <input type="hidden" name="annee" value="<?php echo $currentYear->id ?>" />
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                    <div class="col-md-7 controls">
                        <select onchange="nev_clear_matiere()" id="nev_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                            <option></option>
                            <?php $rsfiliere->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                    <div class="col-md-7 controls">
                        <select onchange="filter_periode(this)" id="nev_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                            <option></option>
                            <?php $rsniveau->getSelectOption("description"); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('periode'); ?></label>
                    <div class="col-md-7 controls">
                        <select onchange="get_liste_matiere()" id="eve_periode" name="periode" placeholder="<?php echo $this->lang->line("periode"); ?>" class="validate[required] width-100">
                            <option></option>
                            <?php $rsperiode->getSelectOption("description", FALSE, array('idNiveau')); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><a  onclick="get_liste_matiere()" class="btn-link"><?php echo $this->lang->line("matiere"); ?> <i class="fa fa-search"></i></a></label>
                    <div class="col-md-7 controls">
                        <select onchange="set_nev_code()" placeholder="<?php echo $this->lang->line("matiere"); ?>" name="matiere" id="nev_matiere" class="validate[required] width-100">
                            <option></option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('type_evaluation'); ?></label>
                    <div class="col-md-7 controls">
                        <select onchange="set_nev_code()"id="nev_type_evaluation" name="type" placeholder="<?php echo $this->lang->line("type_evaluation"); ?>" class="validate[required] width-100">
                            <?php $rsTypeevaluation->getSelectOption("libelle", FALSE, array('code')); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line("datecomposition"); ?></label>
                    <div class="col-md-7 controls">
                        <div class="input-group input-border"> 
                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                            <input id="datecomposition" name="datecomposition" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line("codeevaluation"); ?></label>
                    <div class="col-md-7 controls">
                        <input id="code_nev_auto" name="code_evaluation" readonly class="disabled" type="text" value="<?php echo date('Y') ?>/"  data-annee="<?php echo date('Y') ?>" style="width: 68%;" placeholder="<?php echo $this->lang->line("codeevaluation"); ?>">
                        <input id="code_nev_serie" type="text" style="width: 30%;" disabled  placeholder="<?php echo $this->lang->line("numserie"); ?>">
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">

    var ajax_file_data = null;

    jQuery(document).ready(function ($) {
        $("#frm_new_evaluation select").select2();
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    
    function filter_periode(){
        var niveau = $('#nev_niveau').val();
        $('#eve_periode option').each(function(){
            if($(this).attr('data-idNiveau') == niveau ){
                $(this).removeClass('hide');
            }else{
                $(this).addClass('hide');
            }
        });
    }
    
    function conf_save_evaluation(option) {
        if ($('#frm_new_evaluation').validationEngine("validate")) {
            confirmbox('save_evaluation()');
        }
    }

    function save_evaluation() {
        try {
            var frm_ = $("#frm_new_evaluation");
            var _data = new FormData(frm_[0]);
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/savenew_evaluation",
                type: "post",
                async: false,
                data: _data,
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        closepopupform();
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>" + err, null, "error");
        }
    }

    function nev_clear_matiere() {
        $('#nev_matiere').empty()
    }

    function get_liste_matiere() {
        $('#nev_matiere').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: $("#nev_filiere").val(),
                niveau: $("#nev_niveau").val(),
                periode: $("#eve_periode").val(),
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
                    $('#nev_matiere').append(opt);
                }
            }
        });
    }

    function set_nev_code() {
        $('#code_nev_auto').val($('#code_nev_auto').attr('data-annee') + '/' + $('#nev_type_evaluation option:selected').attr('data-code') + '/' + $('#nev_matiere option:selected').attr('data-code') + '/');
    }

    function select_file() {
        $("#__avatarInput").trigger("click");
    }
 
</script>