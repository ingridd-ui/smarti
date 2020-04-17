<?php
    $this->lang->load("sys_layout", $this->session->userdata('language'));
    $titre1 = "";
    $titre2 = "";
    $error = "";
switch ($status) {
    
    case "current_exercice":
        $error =  $this->lang->line('error_506');
        $titre1 = $this->lang->line('exonotdefine');
        $titre2 = $this->lang->line('contactadmin');
        break;
    case "current_year":
        $error =  $this->lang->line('error_506');
        $titre1 = $this->lang->line('yearnotdefine');
        $titre2 = $this->lang->line('contactadmin');
        break;
    case "next_year":
        $error =  $this->lang->line('error_505');
        $titre1 = $this->lang->line('next_yearnotdefine');
        $titre2 = $this->lang->line('contactadmin');
        break;
    case "current_periode":  
        $error =  $this->lang->line('error_504');
        $titre1 = $this->lang->line('current_periodenotdefine');
        $titre2 = $this->lang->line('contactadmin');
        break;
    default:
}
    
?>
<div class="vd_content-section clearfix">
    <div class="vd_register-page">
        <div class="width-100 ac error_icon">
            <img src="<?php echo base_url() ?>assets/img/sys/error_fixing.gif" alt=" "/>
        </div>
        <h1 style="font-size: 52px; margin-top: -40px; color: #9F2822;" class="font-semibold text-center"><?php echo $error; ?></h1>
        <div class="form-group">
            <div class="col-md-12">
                <h4 class="text-center mgbt-xs-20"><?php echo $titre1; ?></h4>
                <p class="text-center"><?php echo $titre2; ?></p>
                <div id="email-input-wrapper" class="vd_input-wrapper"> <span class="menu-icon"> <i class="fa fa-search"></i> </span>
                    <input type="text" readonly class="width-80" placeholder="...">
                </div>
            </div>
        </div>
    </div>
    <!-- vd_login-page --> 
</div>


