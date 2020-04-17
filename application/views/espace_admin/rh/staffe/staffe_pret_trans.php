<div id="staff_form" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('pret'); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record_pret" role="form" action="#" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#staff_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
        </ul>
        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="staff_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-sm-5 control-label"><?php echo $this->lang->line('employe'); ?></label>
                            <div class="col-sm-7 controls">
                                <select id="pret_employe" placeholder="<?php echo $this->lang->line("employe"); ?>" class=" width-100 validate[required]">
                                    <option></option>
                                    <?php $rsEmployee->getSelectOption("nompren", (isset($record)) ? $record->idEmployee : NULL); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-5 control-label"><?php echo $this->lang->line('remarks'); ?></label>
                            <div class="col-sm-7 controls">
                                <textarea id="pret_remarque" rows="3" name="pret_remarque" class="validate[maxSize[128]]" placeholder="<?php echo $this->lang->line('remarks'); ?>"><?php if (isset($record)) echo $record->remarque; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-5 control-label"><?php echo $this->lang->line('datepret'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="pret_date_pret" value="<?php if (isset($record)) echo date("d/m/Y", strtotime($record->datePret)); ?>" name="pret_date_pret" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-5 control-label"><?php echo $this->lang->line('datedebutremboursement'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="pret_date_debut_remb" value="<?php if (isset($record)) echo date("d/m/Y", strtotime($record->dateDebutRemboursement)); ?>" name="pret_date_debut_remb" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="label-wrapper">
                                    <label class="control-label"><?php echo $this->lang->line('montantpret'); ?></label>
                                </div>
                                <input onkeyup="pret_calculate_mensualite()" placeholder="0,00" id="pret_montant" value="<?php if (isset($record)) echo gl_format_number ($record->montant); ?>" name="pret_montant" type="text" class="validate[required]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="label-wrapper">
                                    <label class="control-label"><?php echo $this->lang->line('nbreechance'); ?></label>
                                </div>
                                <input onkeyup="pret_calculate_mensualite()" placeholder="<?php echo $this->lang->line('nbreechance'); ?>" id="pret_nbreechance" value="<?php if (isset($record)) echo $record->montant/$record->mensualite; ?>" name="pret_nbreechance" type="text" class="validate[required, min[1]]">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="label-wrapper">
                                    <label class="control-label"><?php echo $this->lang->line('mensualite'); ?></label>
                                </div>
                                <input placeholder="0,00" disabled id="pret_mensualite" value="<?php if (isset($record)) echo gl_format_number ($record->mensualite); ?>" name="pret_mensualite" type="text">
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
        $("#pret_employe").select2({alowClear: true})
        clear_select2error();
    });
    
    function pret_calculate_mensualite(){
        mnt = accounting.unformat($("#pret_montant").val());
        ne =   accounting.unformat($("#pret_nbreechance").val());
        if(ne <= 0){
            ne = 1;
        }
        m = mnt/ne;
        $('#pret_mensualite').val(accounting.formatNumber(m,2));
    }
    
    
    function conf_personnelle_pret_update() {
        if ($("#frm_record_pret").validationEngine("validate")) {
            confirmbox("personnelle_pret_update()");
        }
    }

    function personnelle_pret_update() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                id:"<?php if (isset($record)) echo $record->id; ?>",
                employe: $("#pret_employe").val(),
                remarque: $("#pret_remarque").val(),
                datePret: $("#pret_date_pret").val(),
                dateDebutpret: $("#pret_date_debut_remb").val(),
                montantPret: accounting.unformat($("#pret_montant").val()),
                mensualite: accounting.unformat($("#pret_mensualite").val())
            },
            url: "<?php echo base_url() . "resourcehumaine/personnelle_pret_update"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var t = result.target;
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/personnelle_pret');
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
    
    function conf_personnelle_pret_save() {
        if ($("#frm_record_pret").validationEngine("validate")) {
            confirmbox("personnelle_pret_save()");
        }
    }

    function personnelle_pret_save() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                employe: $("#pret_employe").val(),
                remarque: $("#pret_remarque").val(),
                datePret: $("#pret_date_pret").val(),
                dateDebutpret: $("#pret_date_debut_remb").val(),
                montantPret: accounting.unformat($("#pret_montant").val()),
                mensualite: accounting.unformat($("#pret_mensualite").val())
            },
            url: "<?php echo base_url() . "resourcehumaine/personnelle_pret_save"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var t = result.target;
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/personnelle_pret');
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