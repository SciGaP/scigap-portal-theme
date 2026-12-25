<style>
.footer-logos{
	display: flex;
	justify-content: center;
	align-items: center;
	gap: 40px;
	padding: 12px 15px;
	background: rgba(125,165,175,0.4);
}
.footer-logos a{
	flex: 0 1 110px;
	text-align: center;
}
.footer-logos img{
	max-width: 100%;
	max-height: 36px;
}
.footer-logos a:first-child img{
	filter: brightness(0.7); /* its pale letters fade on this background */
}
@media (max-width: 767px) {
.footer-logos{
	gap: 12px;
}
}
</style>
<div class="footer-logos">
	<a href="http://airavata.apache.org/" target="_blank"><img src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/poweredby-airavata-logo.png" alt="Powered by Apache Airavata"></a>
	<a href="http://www.nsf.gov/" target="_blank"><img src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/nsf-logo.png" alt="National Science Foundation"></a>
	<a href="https://www.xsede.org/" target="_blank"><img src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/powered-by-xsede.gif" alt="Powered by XSEDE"></a>
	<a href="http://www.uthscsa.edu/" target="_blank"><img src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/uthscsa-logo.png" alt="UT Health Science Center San Antonio"></a>
	<a href="http://www.iu.edu/" target="_blank"><img src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/iu-logo.png" alt="Indiana University"></a>
	<a href="http://www.sdsc.edu/" target="_blank"><img src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/sdsc-logo.png" alt="San Diego Supercomputer Center"></a>
</div>

<!-- 

<div class="col-md-12">
<h3 class="text-center">Seagrid has evolved from previous invaluable collaborations.</h3>
</div>
<div class="blue-bg col-md-12 old-collaborators">
	<div class="col-md-2">
		<img src="https://gridchem.org/images/CCSlogo.gif">
	</div>
	<div class="col-md-2">
		<img src="https://gridchem.org/images/cctlogo_small.jpg">
	</div>
	<div class="col-md-2">
		<img src="https://gridchem.org/images/ncsalogo.gif">
	</div>
	<div class="col-md-2">
		<img src="https://gridchem.org/images/tacclogo_small.png">
	</div>
	<div class="col-md-2">
		<img src="https://gridchem.org/images/osclogo_small.gif">
	</div>
</div>

-->

<script type="text/javascript">
	if( bw > 767){
        $(".hero-unit").height( bw*0.50);
    }
</script>