<div class="sys-infos">
    <a style="position: absolute; right: 10px; top: 20px;"  onclick="closepopupform()"class="btn vd_btn vd_round-btn btn-xs vd_bg-googleplus mgr-10"><i class="fa fa-times"></i></a>
    <div class="infos-logo">
        <img style="margin-top: 30px; width: 340px;" src="<?php echo base_url(); ?>assets/img/sys/logo_color.png" alt=""/>
    </div>
    <div class="infos-content">
        <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
        <div class="license_text">
            <p>
                <span class="libtext"><?php echo $this->lang->line('licenseto'); ?> : </span>
                <span><?php echo $sys_license_owner; ?></span>
            </p>
            <p>
                <span class="libtext"><?php echo $this->lang->line('version'); ?> : </span>
                <span><?php echo $sys_version; ?></span>
            </p>
            <p>
                <span class="libtext"><?php echo $this->lang->line('serialno'); ?> : </span>
                <span><?php echo $sys_serial_no; ?></span>
            </p>
            <p>
                <span class="libtext"><?php echo $this->lang->line('serverip'); ?> : </span>
                <span><?php echo $serverip; ?></span>
            </p>
        </div>
        <div class="toutdroit">
            <?php echo $this->lang->line('licensereserved'); ?>
        </div>
    </div>
</div>

<style>
    .sys-infos{
        background: url('<?php echo base_url() ?>assets/img/sys/splash.png');
        background-size: 100% 100%;
        width: 100%;
        height: 400px;
    }
    .infos-content{
        background: #fff;
        bottom: 5px;
        box-shadow: 10px 10px 15px #427e5f;
        float: left;
        height: 200px;
        margin: 10px;
        min-width: 260px;
        padding: 10px;
        position: absolute;
        width: 50%;
        border-radius: 10px;
        
    }
    
    .infos-logo{
        width: 100%;
        text-align: center;
    }
    
    .license_text{
        padding: 30px 0 5px 30px;
    }
    
    .libtext{
        font-weight: bold;
    }
    
    .toutdroit{
        position: absolute;
        bottom: 5px;
        right: 15px;
        font-size: 9px;
        font-style: italic;
    }
    
</style>