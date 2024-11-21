<!DOCTYPE html>
<html>
<head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

</head>
<body>

<script type="text/javascript">  
   var sbay_result_url = 'https://vexere.sbaygroup.com/planeWidget.php?Request=';
   var sbay_domain_connect = window.location.hostname;//'bun1.sbay.com.vn';
   (function () {
       var sbay_script_document = document.createElement("script");
       sbay_script_document.type = "text/javascript"; sbay_script_document.async = true;
       sbay_script_document.src =  "https://flight.sbaygroup.com/widget-search-flight.js";
       var s = document.getElementsByTagName("script")[0];
       s.parentNode.insertBefore(sbay_script_document, s);
   })();
</script>
<div class="sbay-widget-search"></div>

</body>
</html>
