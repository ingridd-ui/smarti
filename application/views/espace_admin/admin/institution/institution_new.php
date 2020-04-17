<div id="temp_footer_pic_institution" class="hide">

</div>
<div id="temp_footer_form_institution" class="hide">

</div>
<div data-hascontent="no" id="institution_profile_pic" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget hide">

</div>
<div id="institution_form" data-delete-current-institutionile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $title; ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record_inst" role="form" action="#" class="form-horizontal">
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" id="a_institution_general_info" href="#institution_general_info"><?php echo $this->lang->line('general_info'); ?></a></li>
            <li class="disabled"><a data-toggle="tab" id="a_institution_admin" href="#institution_admin"><?php echo $this->lang->line('admin'); ?></a></li>

            <li class="dropdown"> <a class="dropdown-toggle" data-toggle="dropdown" href="#"> <?php echo $this->lang->line('menu'); ?> <span class="caret"></span> </a>
                <ul class="dropdown-menu" role="menu">
                    <li><a onclick="closepopupform()" href="javascript:"><?php echo $this->lang->line('close'); ?></a></li>
                </ul>
            </li>
        </ul>


        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="institution_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('nom'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_nom" class="validate[required, maxSize[64]]" name="institution_nom" type="text" placeholder="<?php echo $this->lang->line('nom'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('numregistration'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_numregistration" name="institution_numregistration" type="text" class="validate[maxSize[16]]" placeholder="<?php echo $this->lang->line('numregistration'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('dateregistration'); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="institution_dateregistration" name="institution_dateregistration" class="datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="institution_tel" name="institution_tel" type="text" class="validate[maxSize[32]]" placeholder="<?php echo $this->lang->line('tel'); ?>">
                            </div>
                        </div>

                    </div>
                    <div  class="col-xs-6 col-md-4"></div>

                </div>
            </div>
            <div id="institution_admin" class="tab-pane">
                <!--div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('nompren'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="admin_nompren" class="validate[required, maxSize[64]] disabled" name="admin_nompren" type="text" placeholder="<?php echo $this->lang->line('nom'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="admin_login" name="admin_login" type="text" class="disabled validate[required, maxSize[64], custom[email], funcCall[validate_u_email]]" placeholder="<?php echo $this->lang->line('email'); ?>">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('motdepase'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="admin_motdepase" name="admin_motdepase" type="text" class="disabled validate[required, maxSize[10]]" placeholder="<?php echo $this->lang->line('defaultpwd'); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('group'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="admin_group" value="<?php echo $this->lang->line('admin'); ?>"  name="admin_group" type="text" placeholder="<?php echo $this->lang->line('group'); ?>" class="disabled validate[required, maxSize[32]]">
                            </div>
                        </div>

                    </div>
                    <div  class="col-xs-6 col-md-4">

                    </div>
                </div-->

            </div>

        </div>
    </form>
</div>
</div>
<style>
    #institution_form .tab-pane{
        min-height: 250px !important;
    }
</style>

<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bdatepicker/bootstrap-datepicker.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bdatepicker/lang/<?php echo $this->session->userdata('language'); ?>.js"></script> 
<link href="<?php echo base_url(); ?>assets/plugins/bdatepicker/datepicker.css" rel="stylesheet" type="text/css">

<link href="<?php echo base_url(); ?>assets/plugins/validator/validationEngine.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/validator/lang/<?php echo $this->session->userdata('language'); ?>.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/validator/validationEngine.js"></script>

<link href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/css/wysiwyg.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/wysiwyg.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/bwysiwyg.js"></script>

<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/accounting/acct_<?php echo $this->session->userdata('language'); ?>.js"></script>

<script type="text/javascript">
                        var ajax_img_data = null;
                        jQuery(document).ready(function ($) {


                            $(".datepicker").datepicker({
                                language: '<?php echo $this->session->userdata('language'); ?>',
                                format: 'dd/mm/yyyy',
                                autoclose: true
                            });
                            $('#institution_demission_motif_text').wysihtml5();

                        });

                        function confSavenewrecord_institution() {
                            $("#a_institution_general_info").trigger("click");
                            if ($("#frm_record_inst").validationEngine("validate")) {
                                confirmbox("savenew_record()");
                            }
                        }

                        function savenew_record() {
                           $.ajax({
                                type: "POST",
                                data: {
                                    nom: $("#institution_nom").val(),
                                    numregistration: $("#institution_numregistration").val(),
                                    dateregistration: $("#institution_dateregistration").val(),
                                    tel: $("#institution_tel").val(),
                                    nompren: $("#admin_nompren").val(),
                                    login: $("#admin_login").val(),
                                    pwd: $("#admin_motdepase").val(),
                                    groupName: $("#admin_group").val()
                                },
                                url: "<?php echo base_url() . "administration/savenew_institution"; ?>",
                                success: function (data) {
                                    result = isjson(data);
                                    if (result) {
                                        switch ($.trim(result.status)) {
                                            case "success":
                                                var t = result.target;
                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                 
                                                ajaxview('<?php echo base_url(); ?>administration/maj_institution');
                                                closepopupform();
                                                break;
                                            default :
                                                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                                                break;
                                        }
                                    } else {
                                        // msgbox();
                                    }
                                }
                            });
                        }
                        
                            function ajax_validate_u_email() {
                                 var re = "";
                                $.ajax({
                                    type: "POST",
                                    async: false,
                                    data: {
                                        email: $("#admin_login").val()
                                    },
                                    url: "<?php echo base_url() . 'administration/validate_evaluation_email'; ?>",
                                    success: function (data) {
                                        result = isjson(data);
                                        if (result) {
                                            re = $.trim(result.status);
                                        } else {
                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                                        }
                                    }
                                });
                                return re;
                            }

                            function validate_u_email() {
                                if ( ajax_validate_u_email() == "exist") {
                                    return "<?php echo $this->lang->line('jserrdupplicateemail'); ?>";
                                }
                            }


</script>