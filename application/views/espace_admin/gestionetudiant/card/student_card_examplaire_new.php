<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('newexmplaire'); ?></h3>
    </div>
    <form id="frm_examlaire" name="frm_examlaire" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-md-3 control-label"><?php echo $this->lang->line('model'); ?></label>
            <div class="col-md-8 controls">
                <select onchange="display_model()" id="model" name="model" placeholder="<?php echo $this->lang->line("model"); ?>" class="validate[required] width-100">
                    <option></option>
                    <?php $rsModel->getSelectOption("libelle", FALSE, array('bg_img_exple')); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label"></label>
            <div class="col-md-8 controls">
                <img style="margin: 0;" class="thumbnail" id="bg_img_exple" src="" alt="_" />
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label"><?php echo $this->lang->line('recto'); ?></label>
            <div class="col-md-8 controls">
                <input accept=".png, .jpg, .jpeg" class="validate[required]" id="recto" name="recto" type="file">
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label"><?php echo $this->lang->line('verso'); ?></label>
            <div class="col-md-8 controls">
                <input  accept=".png, .jpg, .jpeg" id="verso" name="verso" type="file">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">

    var ajax_file_data = null;

    jQuery(document).ready(function ($) {
        $("#frm_examlaire select").select2();
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });

    function display_model() {
        $('#bg_img_exple').attr('src', '<?php echo base_url() ?>dbfiles/card/template/' + $('#model option:selected').attr('data-bg_img_exple'));
    }

    function conf_save_examplaire() {
        if ($("#frm_examlaire").validationEngine("validate")) {
            confirmbox("save_examplaire()");
        }
    }

    function save_examplaire(target) {
        var avatarForm = $("#frm_examlaire");
        ajax_data = new FormData(avatarForm[0]);
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/student_card_examplaire_save",
                type: "post",
                async: false,
                data: ajax_data,
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                closepopupform();
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_examplaire');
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
        } catch (err) {
            closepopupform();
        }
    }


</script>