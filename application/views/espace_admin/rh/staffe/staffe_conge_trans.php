<div id="new_conge_form" data-target="<?php if (isset($rsEmployeeCurrent) ) echo $rsEmployeeCurrent->id; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('gestionconge'); ?></h3>
    </div>

    <form id="frm_record_profAbs" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("staffe"); ?></label>
            <div class="col-sm-7 controls">
                <select id="listpersonnelle" name="listpersonnelle" placeholder="<?php echo $this->lang->line('listpersonnelle'); ?>" class="width-100 validate[required]">
                    <option></option>
                    <?php $rsEmployee->getSelectOption("nompren", (isset($rsEmployeeCurrent) ? $rsEmployeeCurrent->idEmployee:NULL), "tel"); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line('periodefrom'); ?></label>
            <div class="col-sm-7 controls">
                <div class="input-group input-border"> 
                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                    <input id="periodefrom" name="periodefrom" value="<?php if (isset($rsEmployeeCurrent) ) echo date ("d/m/Y", strtotime($rsEmployeeCurrent->dateDebut)); ?>" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">

                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line('periode_to'); ?></label>
            <div class="col-sm-7 controls">
                <div class="input-group input-border"> 
                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                    <input id="periode_to" name="periode_to" value="<?php if (isset($rsEmployeeCurrent) ) echo date ("d/m/Y", strtotime($rsEmployeeCurrent->dateFin)); ?>" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">

                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line('note'); ?></label>
            <div class="col-sm-7 controls">
                <textarea class="validate[maxSize[128]]" id="note"><?php if (isset($rsEmployeeCurrent) ) echo $rsEmployeeCurrent->note; ?></textarea>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line('ispaid'); ?></label>
            <div class="col-sm-7 controls">
                <div class="vd_radio radio-success">
                            <input <?php if (isset($rsEmployeeCurrent) && $rsEmployeeCurrent->isPaid == 1)  echo "checked"; ?> type="radio" checked value="1" id="ispaid_yes" name="ispaid">
                            <label for="ispaid_yes"> <?php echo $this->lang->line('yes'); ?> </label>
                            <input <?php if (isset($rsEmployeeCurrent) && $rsEmployeeCurrent->isPaid == 0)  echo "checked"; ?>  type="radio" value="0" id="ispaid_no" name="ispaid">
                            <label for="ispaid_no"> <?php echo $this->lang->line('no'); ?> </label>
                          </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#new_conge_form select").select2({allowClear: true});
        clear_select2error();
        $("#periodefrom, #periode_to").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

    });

    function conf_update_staff_conge() {
        if ($("#frm_record_profAbs").validationEngine("validate")) {
            confirmbox("ajax_update_staff_conge()");
        }
    }
   
    

    function ajax_update_staff_conge() {
        var ispaid = $("input[name=ispaid]:checked").val();
        wait();
        $.ajax({
            type: "POST",
            data: {
                target: "<?php if (isset($rsEmployeeCurrent) ) echo $rsEmployeeCurrent->id; ?>",
                employee: $("#listpersonnelle").val(),
                dateDebut: $("#periodefrom").val(),
                dateFin: $("#periode_to").val(),
                note: $("#note").val(),
                ispaid : ispaid
            },
            url: "<?php echo base_url() . "resourcehumaine/conge_staff_update"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/conge_staff');
                            closepopupform();
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }
    
     
    function conf_savenew_staff_conge() {
        if ($("#frm_record_profAbs").validationEngine("validate")) {
            confirmbox("ajax_save_new_staff_conge()");
        }
    }
    
    function ajax_save_new_staff_conge() {
        var ispaid = $("input[name=ispaid]:checked").val();
        $.ajax({
            type: "POST",
            data: {
                employee: $("#listpersonnelle").val(),
                dateDebut: $("#periodefrom").val(),
                dateFin: $("#periode_to").val(),
                note: $("#note").val(),
                ispaid : ispaid
            },
            url: "<?php echo base_url() . "resourcehumaine/conge_staff_savenew"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            if ($("#conge_leaveandrefresh").is(":checked")) {
                                ajaxview('<?php echo base_url(); ?>resourcehumaine/conge_staff');
                                closepopupform();
                            } else {
                                $("#periodefrom").val("");
                                $("#periode_to").val("");
                                $("#note").val("");
                            }
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }




</script>