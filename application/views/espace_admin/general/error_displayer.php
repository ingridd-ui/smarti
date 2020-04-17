<?php
    $this->lang->load("sys_general_error_displayer", $this->session->userdata('language'));
?>
<div class="vd_content-section clearfix">
    <div class="vd_register-page">
        <div class="width-100 ac error_icon">
            <img src="<?php echo base_url() ?>assets/img/sys/error_fixing.gif" alt=" "/>
        </div>
        <h1 style="font-size: 52px; margin-top: -40px; color: #9F2822;" class="font-semibold text-center"><?php echo $this->lang->line($error_code); ?></h1>
        <div class="form-group">
            <div class="col-md-12">
                <h4 class="text-center mgbt-xs-20"><?php echo $this->lang->line($error_code."_des"); ?></h4>
                <p class="text-center"><?php echo $this->lang->line('contactadmin'); ?></p>
                <div id="email-input-wrapper" class="vd_input-wrapper"> <span class="menu-icon"> <i class="fa fa-search"></i> </span>
                    <input type="text" readonly class="width-80" placeholder="...">
                </div>
            </div>
        </div>
    </div>
    <!-- vd_login-page --> 
</div>
