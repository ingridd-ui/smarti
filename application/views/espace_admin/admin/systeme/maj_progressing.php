<?php header('Content-Type: text/html; chart-set=utf-8'); ?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Sublime Gestionnaire</title>
        

        <script>
            var is_authorized_to_leave = false;

            window.onbeforeunload = function (e) {
                if (is_authorized_to_leave) {
                    var message = "<?php echo $this->lang->line('authorized_to_leave'); ?>",
                            e = e || window.event;
                    // For IE and Firefox
                    if (e) {
                        e.returnValue = message;
                    }

                    // For Safari
                    return message;
                }
            };
            

        </script>
    </head>
    <body>
        <div class="layer"></div>  
        <div class="mo">

            <div class="main_contenair">
                <div style="width: 100%;">
                    <img id="koriss_activation_sg_logo" style="width: 240px; height: 100px; position: absolute; right: 110px;" src="<?php echo base_url(); ?>assets/img/sys/logo_green.png" alt=""/>
                </div>
                <div id="step_holder" class="infos-content installing">
                    <img style="position: absolute; top: 0; left: 0;" src="<?php echo base_url(); ?>assets/img/sys/attach.png" alt=""/>
                    <div style="padding: 15px 0 5px 30px;">
                            <legend><?php echo $this->lang->line('installing'); ?></legend>
                            <div class="progress progress-striped active">
                                <div id="installing_progress" class="progress-bar"  role="progressbar" aria-valuenow="2" aria-valuemin="0" aria-valuemax="100" style="width: 5%">
                                    <span id="installing_progress_text">5%</span>
                                </div>
                            </div>
                            <div class="thumbnail installing_task" id="installing_task">
                                <div id="task_head"></div>
                            </div>
                    </div>
                </div>
            </div>  
        </div>
    </body>
<style type="text/css">
    .layer{
        width: 100%;
        height: 100%;
        position: fixed;
        top: 0;
        left: 0;
        background: #000;
        opacity: 0.4;
        z-index: 1000;
    }
    .mo{
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        text-align: center;
    }

    .main_contenair{
        background :url("<?php echo base_url(); ?>assets/img/sys/splash.png");
        background-size: 100% 100%;
        position: relative;
        top: 40px;
        width: 900px !important;
        height: 450px;
        margin: auto;
        padding: 15px;
        z-index: 1050;
        box-shadow: 0px 10px 30px 10px;
    }

    




    .infos-content{
        background: #fff;
        bottom: 5px;
        box-shadow: 10px 10px 15px #427e5f;
        float: left;
        margin: 10px;
        min-width: 260px;
        padding: 10px;
        position: absolute;
        border-radius: 10px;
    }




    .installing{
        height: 420px;
        width: 54%;
    }

    .installing_task{
        width: 100%;
        overflow-y: auto;
        overflow-x: auto;
        height: 300px;
    }

    .installing_task div{
        margin: 0;
        max-width: 450px;
        text-align:left;
    }
    
    
    .thumbnail {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    display: block;
    line-height: 1.42857;
    margin-bottom: 20px;
    padding: 4px;
    transition: all 0.2s ease-in-out 0s;
    width: 460px;
}


.progress {
     background-color: #f5f5f5;
     border-radius: 4px;
     box-shadow: 0px 1px 2px rgba(0, 0, 0, 0.1) inset;
     height: 20px;
     margin-bottom: 20px;
     overflow: hidden;
}

.progress.active .progress-bar, .progress-bar.active {
     animation: 2s linear 0s normal none infinite running progress-bar-stripes;
}

.progress-bar[aria-valuenow="1"], .progress-bar[aria-valuenow="2"] {
     min-width: 30px;
}

.progress-striped .progress-bar, .progress-bar-striped {
     background-image: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 25%, rgba(0, 0, 0, 0) 25%, rgba(0, 0, 0, 0) 50%, rgba(255, 255, 255, 0.15) 50%, rgba(255, 255, 255, 0.15) 75%, rgba(0, 0, 0, 0) 75%, rgba(0, 0, 0, 0));
     background-size: 40px 40px;
}

.progress-bar {
     background-color: #428bca;
     box-shadow: 0px -1px 0px rgba(0, 0, 0, 0.15) inset;
     float: left;
     height: 100%;
     transition: width 0.6s ease 0s;
     width: 0px;
}



</style>