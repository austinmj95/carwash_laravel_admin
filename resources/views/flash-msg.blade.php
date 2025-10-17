<!-- sucess msg -->
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
	  
	  
@if ($message = Session::get('success'))
<div class="alert alert-success alert-block" id="box">
	<!-- <button type="button" class="close" data-dismiss="alert">×</button>	 -->
        <strong >{{ $message }}</strong>
</div>
@endif


@if ($message = Session::get('error'))
<div class="alert alert-danger alert-block" id="box">
	<!-- <button type="button" class="close" data-dismiss="alert">×</button>	 -->
        <strong >{{ $message }}</strong>
</div>
@endif


@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-block" id="box">
	<!-- <button type="button" class="close" data-dismiss="alert">×</button>	 -->
	<strong >{{ $message }}</strong>
</div>
@endif


@if ($message = Session::get('info'))
<div class="alert alert-info alert-block" id="box">
	<!-- <button type="button" class="close" data-dismiss="alert">×</button>	 -->
	<strong >{{ $message }}</strong>
</div>
@endif


@if ($errors->any())
<div class="alert alert-danger" id="box">
	<!-- <button type="button" class="close" data-dismiss="alert">×</button>	 -->
	Please check the form below for errors
</div>
@endif

 <script>
   $(document).ready(function() {
      $(".close").on('click' ,function(){
      $('.alert-block').hide();
      });
   });   
   </script>


   <script>
	//    alert('heloo');
      $(document).ready(function(){
        setTimeout(() => {
		   $('#box').hide();
		   }, 4000);
      });
  </script>