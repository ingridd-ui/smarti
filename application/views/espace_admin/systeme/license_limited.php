<?php
    $this->lang->load("sys_layout", $this->session->userdata('language'));
    $titre1 = "";
    $titre2 = "";
    $error = "";
switch ($errorCode) {
    case "noIns":
        $error =  $this->lang->line('license_limited');
        $titre1 = $this->lang->line('license_limited_noIns').": ".$number;
        $titre2 = $this->lang->line('contactadmin');
        break;
    case "noUser":
        $error =  $this->lang->line('license_limited');
        $titre1 = $this->lang->line('license_limited_user').": ".$number;
        $titre2 = $this->lang->line('contactadmin');
        break;
    case "noYear":  
        $error =  $this->lang->line('license_limited');
        $titre1 = $this->lang->line('license_limited_annee').": ".$number;;
        $titre2 = $this->lang->line('contactadmin');
        break;
    case "newYearNext":  
        $error =  $this->lang->line('newYearNext');
        $titre1 = $this->lang->line('newyearnotallowed');
        $titre2 = $this->lang->line('contactadmin');
        break;
    default:
}
    
?>
<div style="border: none;" class="vd_content-section clearfix">
    <a style="position: absolute; right: 10px; top: 20px;"  onclick="closepopupform()"class="btn vd_btn vd_round-btn btn-xs vd_bg-googleplus mgr-10"><i class="fa fa-times"></i></a>
    <div style="width: 100%;" class="vd_register-page">
        <div class="width-100 ac error_icon">
            <img src="<?php echo base_url() ?>assets/img/sys/reading_red.gif" alt=" "/>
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


