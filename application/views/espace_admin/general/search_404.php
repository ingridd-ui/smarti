<?php
    $this->lang->load("sys_userguide", $this->session->userdata('language'));
?>
<div class="vd_content-section clearfix">
    <div class="vd_register-page">
        <div class="width-100 ac error_icon">
            <img src="<?php echo base_url() ?>assets/img/sys/bringing_document.gif" alt=" "/>
        </div>
        <h1 style="color: #9F2822;" class="font-semibold text-center"><?php echo $this->lang->line('topicnotfound'); ?></h1>
        <div class="form-group">
            <div class="col-md-12">
                <h4 class="text-center mgbt-xs-20"><?php echo $this->lang->line('content404'); ?></h4>
                <p class="text-center"><?php echo $this->lang->line('pleaserefersearchoption'); ?></p>
                <div id="email-input-wrapper" class="vd_input-wrapper"> <span class="menu-icon"> <i class="fa fa-search"></i> </span>
                    <input type="text" readonly class="width-80" placeholder="...">
                </div>
            </div>
        </div>
    </div>
    <!-- vd_login-page --> 
</div>
