<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('newanneefiscale'); ?></h3>
    </div>

    <form id="frm_newanneefiscale" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-md-3 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-md-8 controls">
                <input value="<?php echo date('Y') ?>" class="validate[required,maxSize[64]]" type="text" id="newanneefiscale_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label"><?php echo $this->lang->line("datedebut"); ?></label>
            <div class="col-md-5 controls">
                <div class="input-group input-border"> 
                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                    <input value="<?php echo date('01/01/Y') ?>" id="anneefiscale_datedebut" name="datedebut" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label"><?php echo $this->lang->line("datefin"); ?></label>
            <div class="col-md-5 controls">
                <div class="input-group input-border"> 
                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                    <input value="<?php echo date('31/12/Y') ?>" id="anneefiscale_datefin" name="datefin" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label"></label>
            <div class="col-md-5 controls">
                <div class="vd_checkbox checkbox-danger">
                    <input checked value="1" id="closecurrentyear" type="checkbox">
                    <label for="closecurrentyear"> <?php echo $this->lang->line("closecurrentyear"); ?> </label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label"></label>
            <div class="col-md-5 controls">
                <div class="vd_checkbox checkbox-danger">
                    <input checked value="1" id="reportnouveau" type="checkbox">
                    <label for="reportnouveau"> <?php echo $this->lang->line("reportnouveau"); ?> </label>
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });

    function anneefiscale_conf_save() {
        if ($("#frm_newanneefiscale").validationEngine("validate")) {
            confirmbox("anneefiscale_save()");
        }
    }

    function anneefiscale_save() {
        $.ajax({
            type: "POST",
            data: {
                libelle: $("#newanneefiscale_libelle").val(),
                datedebut: $("#anneefiscale_datedebut").val(),
                datefin: $("#anneefiscale_datefin").val(),
                closecurrentyear: ($('#closecurrentyear').prop('checked')) ? 1:0,
                reportnouveau: ($('#reportnouveau').prop('checked')) ? 1:0,
            },
            url: "<?php echo base_url() . "comptabilite/annee_fiscale_save"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }




</script>