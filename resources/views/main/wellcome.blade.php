<!--PEN CODE-->
@if(Auth::user()->role == 0)
<div class="blog-card alt">
	<div class="photo photo3"></div>
	<!--<ul class="details">
		<li class="author"><a href="#">Jane Doe</a></li>
		<li class="date">July. 15, 2015</li>
		<li class="tags">
			<ul>
				<li><a href="#">Learn</a></li>
				<li><a href="#">Code</a></li>
				<li><a href="#">JavaScript</a></li>
			</ul>
		</li>
	</ul>-->
	<div class="description">
		<h1>Bienvenido al Diagnóstico Institucional</h1>
		<h2></h2>
		<p class="summary" ng-if="user.has_quiz_resolved==0" style="font-size: 25px;">Aún no has realizado tu evaluación.</p>
		<!--<a href="#"></a>-->
        <br><br>
        <a class="btn home-button-three btn-lg" href="#/company/information" style="font-size: 32px;" target="_self" ng-if="user.has_quiz_resolved==0">¡Realízala!</a>
        
        <p class="summary" ng-if="user.has_quiz_resolved==1" style="font-size: 25px;">Ya has realizado tu diagnóstico.</p>
        <br><br>
        <a class="btn home-button-three btn-lg" href="#/company/information" style="font-size: 32px;" target="_self" ng-if="user.has_quiz_resolved==1">¡Mira tus Resultados!</a>
	</div>
</div>
@endif

<div class="blog-card">
	<div class="photo photo1"></div>
	<!--<ul class="details">
		<li class="author"><a href="#">John Doe</a></li>
		<li class="date">Aug. 24, 2015</li>
		<li class="tags">
			<ul>
				<li><a href="#">Learn</a></li>
				<li><a href="#">Code</a></li>
				<li><a href="#">HTML</a></li>
				<li><a href="#">CSS</a></li>
			</ul>
		</li>
	</ul>-->
	<div class="description">
		<h1>Apoyo Resiliencia</h1>
		<h2>Misión</h2>
		<p class="summary">Fortalecer organizaciones sin fines de lucro implementando las mejores prácticas del sector social, con el fin de establecer bases sólidas y fomentar la creación y crecimiento de proyectos autosustentables, para mejorar la calidad de vida de los más vulnerables.</p>
		<!--<a href="#">Read More</a>-->
        
        <!--<a class="btn home-button-primary btn-lg" href="http://intranet.advanzer.com/" target="_blank">¡Con&oacute;cela ahora!</a>-->
        <h2>Visión</h2>
		<p class="summary">Ser la asociación líder en fortalecimiento institucional implementando las mejores prácticas del mundo de la Filantropía.</p>
		<!--<a href="#">Read More</a>-->
        
        <a class="btn home-button-primary btn-lg" href="https://apoyoresiliencia.org/" target="_blank">¡Ir ahora!</a>
	</div>
</div>

<div class="blog-card alt">
	<div class="photo photo2"></div>
	<!--<ul class="details">
		<li class="author"><a href="#">Jane Doe</a></li>
		<li class="date">July. 15, 2015</li>
		<li class="tags">
			<ul>
				<li><a href="#">Learn</a></li>
				<li><a href="#">Code</a></li>
				<li><a href="#">JavaScript</a></li>
			</ul>
		</li>
	</ul>-->
	<div class="description">
		<h1>Universidad del Bien</h1>
		<h2></h2>
		<p class="summary">Fortalecer organizaciones sin fines de lucro implementando las mejores prácticas del sector social, con el fin de establecer bases sólidas y fomentar la creación y crecimiento de proyectos autosustentables, para mejorar la calidad de vida de los más vulnerables.</p>
		<!--<a href="#"></a>-->
        <br><br>
        <a class="btn home-button-two btn-lg" href="http://159.89.151.82:81/" target="_blank">¡Con&oacute;cela ahora!</a>
	</div>
</div>