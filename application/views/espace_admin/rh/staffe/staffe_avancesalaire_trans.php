<div id="staff_form" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('avancesalaire'); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record_avancesalaire" role="form" action="#" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#staff_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
        </ul>
        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="staff_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('employe'); ?></label>
                            <div class="col-sm-7 controls">
                                <select id="avancesalaire_employe" placeholder="<?php echo $this->lang->line("employe"); ?>" class=" width-100 validate[required]">
                                    <option></option>
                                    <?php $rsEmployee->getSelectOption("nompren", (isset($record)) ? $record->idEmployee : NULL); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('remarks'); ?></label>
                            <div class="col-sm-7 controls">
                                <textarea id="avancesalaire_remarque" rows="3" name="avancesalaire_remarque" class="validate[maxSize[128]]" placeholder="<?php echo $this->lang->line('remarks'); ?>"><?php if (isset($record)) echo $record->remarque; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('dateoctroie'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="avancesalaire_date_avancesalaire" value="<?php if (isset($record)) echo date("d/m/Y", strtotime($record->dateOctroie)); ?>" name="avancesalaire_date_avancesalaire" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('montant'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="avancesalaire_montant" value="<?php if (isset($record)) echo gl_format_number ($record->montant) ?>" type="text" placeholder="0,00" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $("#avancesalaire_employe").select2({alowClear: true})
        clear_select2error();
    });
    
    function avancesalaire_calculate_mensualite(){
        mnt = accounting.unformat($("#avancesalaire_montant").val());
        ne =   accounting.unformat($("#avancesalaire_nbreechance").val());
        if(ne <= 0){
            ne = 1;
        }
        m = mnt/ne;
        $('#avancesalaire_mensualite').val(accounting.formatNumber(m,2));
    }
    
    
    function conf_personnelle_avancesalaire_update() {
        if ($("#frm_record_avancesalaire").validationEngine("validate")) {
            confirmbox("personnelle_avancesalaire_update()");
        }
    }

    function personnelle_avancesalaire_update() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                id:"<?php if (isset($record)) echo $record->id; ?>",
                employe: $("#avancesalaire_employe").val(),
                remarque: $("#avancesalaire_remarque").val(),
                dateOctroie: $("#avancesalaire_date_avancesalaire").val(),
                montant: accounting.unformat($("#avancesalaire_montant").val())
            },
            url: "<?php echo base_url() . "resourcehumaine/personnelle_avancesalaire_update"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var t = result.target;
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/personnelle_avancesalaire');
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "warning");
                }
            }
        });
    }
    
    function conf_personnelle_avancesalaire_save() {
        if ($("#frm_record_avancesalaire").validationEngine("validate")) {
            confirmbox("personnelle_avancesalaire_save()");
        }
    }

    function personnelle_avancesalaire_save() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                employe: $("#avancesalaire_employe").val(),
                remarque: $("#avancesalaire_remarque").val(),
                dateOctroie: $("#avancesalaire_date_avancesalaire").val(),
                montant: accounting.unformat($("#avancesalaire_montant").val())
            },
            url: "<?php echo base_url() . "resourcehumaine/personnelle_avancesalaire_save"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var t = result.target;
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/personnelle_avancesalaire');
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "warning");
                }
            }
        });
    }

</script>