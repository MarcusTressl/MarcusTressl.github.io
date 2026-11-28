<?php
//--------------------------------------------------------- DEFINITIONS: GLOBAL CONSTANTS ---------------------------------------------------------------
define("dir_include","../include/");// dir has to exist
define("dir_graphics",dir_include."graphics/");// dir has to exist
define("dir_css",dir_include."css/");// dir has to exist
define("my_url","http://".$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF']);// the full url of this script
define("my_filename",basename(my_url));// the filename (containing extension) of this script w/o any path
//define("my_parameters",$_SERVER['QUERY_STRING']);// GET-Parameter (ohne ?) die beim Aufruf benutzt wurden
if ($_SERVER['QUERY_STRING']=='') define("my_parameters",'');
else define("my_parameters",'?'.str_replace ('&','&amp;',$_SERVER['QUERY_STRING']));// GET-Parameter mit ? (falls vorhanden), die beim Aufruf benutzt wurden
define("ip_address",getenv('REMOTE_ADDR'));// IP-Address of the visitor
define("my_email","marcus.tressl@manchester.ac.uk"); // e-mail of the owner
define("timestamp",time()); // UNIX-time. An integer
define("timedate",date('Y-m-d H:i:s',timestamp));// when modifying the mask, make sure that the function strtotime can still understand the mask
define('referer',str_replace ('&','&amp;',array_key('HTTP_REFERER',$_SERVER,'')));
define("public_pwd_file",dir_include."public_key.txt");// dir has to exist
define("host", "http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/");// the URL of the hosts homedirectory with trailing / (where the owner of this script has write-access)
define("host_local","http://localhost/html/RAAG/www/");// the URL of the local host with trailing /  (which might serve as a mirror of "host")
define("I_am_local",!is_int(strpos ( my_url,host)));// 'true' if at local_host, 'false' if at host
//$value= ( expression ) ? value_if_expression_is_true  :  value_if_expression_is_false
if (I_am_local) define("reference_url",'');
	else define("reference_url",host);
define("my_path_on_host",str_replace ( my_filename, '',str_replace ( host_local, '',str_replace ( host, '', my_url))));// the path of the current script with trailing / if nonvoid, relative to "host", "local_host" respectively
//																									is here automatically extracted from "my_url" and "host", "host_local"
//  		ab PHP 5 steht die Funktion str_ireplace zur Verfuegung (case insensitive version of str_replace):
//define("my_path_on_host",str_ireplace ( my_filename, '',str_ireplace ( host_local, '',str_ireplace ( host, '', my_url))));// the path of the current script, relative to "host", "local_host" respectively
////																									is here automatically extracted from "my_url" and "host", "host_local"
define("base_dir",getcwd());
//------------------------------------------------------------------- DEFINITIONS: CODE TEMPLATES ---------------------------------------------------------------------------------------------------------
define("space","&nbsp;&nbsp;&nbsp;&nbsp;");
define("spaceX",space.space.space.space);
define ('DOCTYPE','<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">');
define ('CharacterEncoding','<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">');
define('html_check_links', '
<hr><div align="center"><a href="http://validator.w3.org/" class="pale">Manual HTML</a>'.space.'
<a href="http://validator.w3.org/check/referer" class="pale">Automatic HTML</a>'.space.space.space.'
<a href="http://jigsaw.w3.org/css-validator/#validate-by-input" class="pale">Manual CSS</a>'.space.'
<a href="http://jigsaw.w3.org/css-validator/check/referer" class="pale">Automatic CSS</a>'.space.space.space.'
<a href="http://validator.w3.org/checklink" class="pale">Manual Links</a>'.space.'
<a href="http://validator.w3.org/checklink?uri='.my_url.'" class="pale">Automatic Links</a>'.
//  the standard options for the automatic link checker is:    &amp;hide_type=all&amp;depth=&amp;check=Check
'</div><hr>'
);
define('html_last_modified', '<div align="right">Site maintained by
<a href="http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/">Marcus Tressl</a>. Last modified: '.
 date( "l, jS F Y.", getlastmod() )
.'</div>');


//--------------------------------------------------------- DEFINITIONS:  LOCAL CONSTANTS-------------------------------------------------------------------------------------------------------------------------
//---------------------------------------------------------END CONSTANTS-------------------------------------------------------------------------------------------------------------------------
/*
---------------------------------------------------------- FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
function array_key( $key , $array , $alternative){
	return (array_key_exists($key , $array ) ) ? $array[$key] : $alternative;
}//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
/*
---------------------------------------------------------- END FUNCTIONS ---------------------------------------------------------------------------------------------------------------------
*/
echo DOCTYPE.'<html><head>'.CharacterEncoding;
?>
<META name="DC.Language" content="en">
<META name="DC.Format" content="text/html">
<META name="DC.Type" content="Text">
<META name="DC.Identifier" content="<?php echo host.my_filename;?>">
<META name="DC.Publisher" content="Marcus Tressl">
<META name="DC.Description" content="Model Theory, LYMoTS">
<META name="DC.Title" content="Model Theory, LYMoTS">
<META name="keywords" lang="en"
      content="mathematics, logic, model theory">
<META http-equiv="content-type" content="text/html; charset=ISO-8859-1">

<META name="robots" content="index">
<META name="revisit-after" content="5 days">
<META http-equiv="cache-control" content="no-cache">
<META http-equiv="pragma" content="no-cache">
<META http-equiv="expires" content="3600">
<TITLE>Model Theory, LYMoTS</TITLE>
</HEAD>

<!--<body style="background-image: url(<?php echo dir_graphics;?>gradient69886225.png); background-repeat: repeat-x; background-color: #ffeecc; ">-->

 <BODY>

<br>
<p align="center"><font size="4"><a href="<?php echo host.'events/'.my_filename; ?>">Lancashire Yorkshire Model Theory Seminar</a></font>
<p align="center">A regular series of meetings of the model theorists in Leeds, Manchester and Preston,
supported by the London Mathematical Society until 2024.
</p>

<p align="center">If you would like to subscribe to (or unsubscribe from) the LYMoTS mailing list, please visit
<a href=" https://www.jiscmail.ac.uk/cgi-bin/wa-jisc.exe?A0=LYMOTS">subscription</a></p>
<hr><hr>
<!--
<p align="center">
		<b>The 34<sup>th</sup> meeting  will be on June 15<sup>th</sup>, 2026 in Leeds.</b>
		<br>
		<br>
		Speakers are Moreno Invitti (Lyon), Paolo Marimon (Oxford), Abhiram Natarajan (Warwick), John Stones-Waters (Manchester)
     <br>
		Talks will be taking place between 11.00 and 17.30, the schedule will be announced here soon.
		</p>
-->
<h3 align="center">
		The 34<sup>th</sup> meeting  will be on June 15<sup>th</sup>, 2026 in Leeds.</h3>
<div align="center">
<b>Venue</b>: <a href="https://maps.app.goo.gl/ayQyqsabQdCU6V5B6">MALL, School of Mathematics</a>, University of Leeds.
<!--<a href="https://www.leeds.ac.uk/campusmap">Campus Map</a>;-->
<a href="https://www.google.co.uk/maps/dir/Leeds+station,+New+Station+Street,+Leeds+LS1+5DL,+United+Kingdom/53.8056952,-1.5544439/@53.800519,-1.5599437,15z/data=!3m1!4b1!4m9!4m8!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476008!2d53.7948289!1m0!3e2?hl=en">
Walking from Leeds railway station to MALL, School of Mathematics</a>
</div>

<br>
<table width="80%" border="1" align="center">
<tr><td>10:45-11:00</td>
<td>Arrival</td>
</tr>
<tr><td>11:00-12:00</td>
<td> <a href="">Moreno Invitti</a> (Lyon)<br>
Title: <i>Skew Braces of Finite Morley Rank</i><br>
<span style="font-family: monospace;">Abstract</span>:
Skew braces are a class of algebraic structures introduced by Guarnieri and Ven-
dramin to study set-theoretic solutions of the Yang–Baxter equation. A skew brace
consists of a set equipped with two group operations satisfying a compatibility con-
dition known as skew-left distributivity. This framework bridges group theory, ring
theory, and mathematical physics, and has attracted growing interest from an algebraic
perspective in recent years. Notions such as solvability and nilpotency—particularly
(strong) left nilpotency—have been developed and explored within this context.
<br>
In this talk, we investigate skew braces under the assumption of finite Morley rank,
a model-theoretic concept that generalizes the idea of dimension from algebraic geom-
etry. In particular, we present a complete classification of skew braces of Morley rank
at most 3. Additionally, we prove that if both the additive and multiplicative groups of
a skew brace are nilpotent, then the skew brace is strongly left nilpotent. Finally, under
an assumption concerning the length of chains of left ideals, we show that if both the
additive and multiplicative groups are solvable, then the skew brace is weakly solvable.
</td>
</tr>
<tr>
<td>12:00-13:00</td>
<td> <a href="">John Stones-Waters</a> (Manchester)<br>
Title: <i>The Model Theory of Lattice-Ordered Groups with a Valuation</i><br>
<span style="font-family: monospace;">Abstract</span>:
 (Abelian) ℓ-groups are abelian groups equipped with a lattice order compatible
with addition. A prototypical example is the additive group of continuous real-
valued functions on a topological space.
<br>
As well as being an interesting variety of groups in their own right, ℓ-groups are
also central objects in a wide array of modern mathematics, such as in functional analysis as reducts of rings of real-valued continuous functions on a topological space; and in valuation theory as the value groups of valued fields. In particular, a greater understanding of their model theory should hopefully advance our understanding of these areas also.
<br>
Work by Glass and Pierce in 1980 showed that the theory of ℓ-groups
admits no model companion. In this talk, we will look at recent work of
mine which seeks to rectify this problem. In particular, we define a multi-
sorted extension for ℓ-groups, which behaves like the ℓ-group C(X) equipped
with the map P : C(X) → Pow(X) sending f to the set {x ∈ X | f(x) ⩾0}.
<br>
We will see that this theory admits well-behaved representations, generalising
well-known results from the theory of ℓ-groups. Further, we will show that this
theory is companionable, and this model companion is complete, with quantifier elimination in a small language extension. Time permitting, we will also briefly discuss other work in this area, including a similar result for the case of ordered abelian groups.

</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-15:30</td>
<td> <a href="https://abhiramnatarajan.github.io/">Abhiram Natarajan</a> (Warwick)<br>
Title: <i>Pushing Discrete Geometry from the Real Algebraic to the O-minimal World</i><br>
<span style="font-family: monospace;">Abstract</span>:
Bounding Betti numbers of semialgebraic sets has a 70+ year history where questions
are studied because they are interesting in their own right, and also
because they have applications in many areas. Indeed, such bounds are
crucial in incidence geometry and other closely related areas, especially
in tools such as the seminal Polynomial Partitioning theorem proved by
Guth and Katz. To push discrete geometry into settings where
the sets are no longer semialgebraic, but are definable
in any arbitrary o-minimal structure, one needs similar precise
bounds on the Betti numbers of definable sets.
<br>
I will talk about some of my work along this line. In particular,
I will talk about some of my work investigating if an
analogue of the Polynomial Partitioning theorem can be
established in the o-minimal world. I will then talk about
our work in generalizing the polynomial partitioning
theorem to settings that involve semi-Pfaffian sets.
I will then discuss some avenues for future research that I think are particularly important.

</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td>
<td> <a href="https://paolomarimon.github.io/">Paolo Marimon</a> (Oxford)<br>
Title: <i>Mixed identities and Neumann's lemma.</i><br>
<span style="font-family: monospace;">Abstract</span>:
This is joint work with Michael Pinsker. A mixed identity for a group
$G$ is a word $w(x_1, \dots, x_r, g_1,\dots, g_n)$ in the language of
groups (with variables $x_1,\dots, x_r$ and constants $g_1, \dots, g_n\in G$)
such that for any $h_1, \dots, h_r\in G$, $w(h_1, \dots, h_r, g_1,\dots, g_n)=1$.
For example, in an Abelian group, $x y x^{-1} y^{-1}$ is a mixed identity (without constants).
A mixed identity is singular if forgetting the constants
and reducing the resulting resulting word, we get the identity.
For example, $x g x^{-1}$ is singular, but $x g x$ is not.
Recently, Bodirsky, Schneider, and Thom conjectured that if $G$
is the automorphism group of an $\omega$-categorical structure,
then all of its mixed identities are singular. We prove that if
$G$ has an action with no algebraicity, then all of its mixed identities are singular.
Our result applies to the automorphism groups of a large class of $\omega$-categorical structures,
including $(\mathbb{Q}, <)$, for which the aforementioned conjecture was open,
but also to several other groups of interest to geometric
group theory, such the Thompson group $F$, whose mixed
identities were studied in works of Ivanov, Słanina, and
Zarzycki, or the homeomorphism groups of manifolds.
More generally, we prove that all mixed identities of a group $G$ are singular as long as
$G$ admits an action for which algebraic closure forms a modular
pregeometry and satisfies a certain higher dimensional variant
of Neumann's lemma.
This covers also infinite vector spaces over finite fields,
whose mixed identities were studied by Bradford, Schneider, and Thom by different methods.

</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td></tr>
</table>

<br>

<hr><hr>
<h3 align="center">Previous meetings</a></h3>
<hr><hr>


<h3 align="center">The 33<sup>rd</sup> meeting will
take place on January 23<sup>rd</sup>, 2025 in Manchester.</a></h3>


<!--<center>
<span style="color: Red">Unusual Venue</span>: Theatre 2 on the ground floor in the
<a href="https://www.manchester.ac.uk/about/maps/interactive-map/?id=30">Crawford House</a>, The University of Manchester. The entrance is on Booth Street E.
</center>-->

<center>
Venue: G.209 on the ground floor in the Mathemeatics Department
( = <a href="https://www.manchester.ac.uk/about/maps/interactive-map/?id=44">Alan Turing Building</a>).
</center>



<br>
<table width="80%" border="1" align="center">
<tr><td>10:45-11:00</td>
<td>Arrival</td>
</tr>
<tr><td>11:00-12:00</td>
<td> <a href="">Cas Burton</a> (Manchester)<br>
Title: <i>A Basis Theorem for Rings with Commuting Generalised Hasse-Schmidt Operators</i><br>
<span style="font-family: monospace;">Abstract</span>:
In 1961, Kolchin proved the differential basis theorem for a differential ring with multiple derivations,
provided the base ring has ACC on radical differential ideals.
A few years later, Cohn presented the difference-differential basis theorem.
Generalising this work, I will present a basis theorem for polynomial rings
equipped with commuting generalised Hasse-Schmidt operators (in the sense of Moosa and Scanlon).
This recovers the differential basis theorem of Kolchin and the difference-differential basis theorem of Cohn.
</td>
</tr>
<tr>
<td>12:00-13:00</td>
<td> <a href="">Angus Matthews</a> (Leeds)<br>
Title: <i>Residually constructible extensions</i><br>
<span style="font-family: monospace;">Abstract</span>:
We introduce a class of tame extensions of real closed valued fields,
called 'residually constructible extensions', and show that these extensions
are reasonably robust, while also having much simpler behaviour than arbitrary extensions.
In particular, we show that if E&lt;E_* is a residually constructible extension,
and the value group of E_* does not contain a copy of \aleph_1,
then for any intermediate E&lt;E_2&lt;E_*, the subextension E&lt;E_2 is also residually constructible.
We also show that two residually constructible extensions E&lt;E_1,E_2 are isomorphic over E
if their residue fields res(E_1),res(E_2) are isomorphic over res(E),
in sharp contrast to arbitrary extensions.
We then apply these results to answer a question of Marcus Tressl.
(Joint work with Pietro Freni).
</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-15:30</td>
<td> <a href="https://www.maths.ox.ac.uk/people/jamshid.derakhshan">Jamshid Derakhshan</a> (Oxford)<br>
Title: <i>Imaginaries in products and the ring of adeles of number fields (joint work with Ehud Hrushovski)</i><br>
<span style="font-family: monospace;">Abstract</span>:
In the 1950’s, Mostowski and Feferman-Vaught proved preservation theorems for various products of algebraic structures.
Their main result is a quantifier elimination for “generalized products” relative” to the factors in a natural Boolean sense.
<br>
The question arises as to whether one can describe the imaginaries in products (and generalized and restricted products)
in terms of the imaginaries in the factors.
<br>
In joint work with Ehud Hrushovski we have given a positive solution to this problem.
The proofs connect the model theory of products and Feferman-Vaught theorems to geometric stability theory,
including structure theorems for liaison groups and other definable groups, and to descriptive set theory
of smooth Borel equivalence relations, including dichotomy theorems of Harrington-Kechris-Louveau and Glim-Efros.
<br>
As an application, which was also the motivation, using the recent Hils-Rideau-Kikuchi
uniform p-adic elimination of imaginaries we describe the imaginaries of the ring of
adeles of the rational numbers and prove weak elimination of imaginaries for the adeles in a natural geometric language.
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td>
<td> <a href="https://personalpages.manchester.ac.uk/staff/omar.sanchez/">Omar Le&oacute;n S&aacute;nchez</a> (Manchester)<br>
Title: <i>Forking in differentially closed fields of positive characteristic.</i><br>
<span style="font-family: monospace;">Abstract</span>:
In theories like ACF (algebraically closed fields), SCF (separably closed fields), and DCF<sub>0</sub>
(differentially closed fields of characteristic zero), we know what forking
looks like: it is described by some "algebraic" notion of independence.
These "algebraic notion" is usually of the form "linear disjointness" (and sometimes "p-disjointness" in positive characteristic). It's been almost 50 years since Shelah proved that DCF_p (differentially closed fields of characteristic p>0) is stable, but no "algebraic" description of forking was known... until now.
<br>
This is joint work with Piotr Kowalski and Amador Martin-Pizarro.
</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td></tr>
</table>

<br>




<hr>

<br>

<h3 align="center">The 32<sup>nd</sup> meeting will be a two day meeting following the <a href="https://sites.google.com/view/bmc2024">British Mathematical Colloquium</a>
and will take place on June 20<sup>th</sup> and June 21<sup>st</sup>, 2024 in Manchester.</a></h3>
<p align="center">This meeting is also sponsored by the <a href="https://www.blc-logic.org/">BLC</a></p>


<center>
Venue: G.209 (ground floor)  in the
<a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>

<p align="center"> Since we expect higher numbers than usual, could you <span style="color: Red">please register</span> for this event
at <a href="https://forms.office.com/e/0qAzFRVTq2">https://forms.office.com/e/0qAzFRVTq2</a>
by Friday 14 June 12pm. This will also be important so that we know how many people will be at the dinner on Thursday 20 June.
</p>
<br>

<br>

<center>
<b>Thursday, June 20</b>
</center>
<br>
<table width="80%" border="1" align="center">
<tr><td>14:00-15:00</td><td> <a href="">Martin Bays</a> (Oxford)<br>
Title: <i>Expanding polynomials and approximate actions</i><br>
<span style="font-family: monospace;">Abstract</span>: I will present recent work with Tingxiang Zou
on using model theoretic techniques to extend the Elekes-Szabó group recognition theorem to
the case of group actions. A special case recovers the Elekes-Rónyai theorem on expansion of
bivariate polynomials and generalises it to families of bounded degree polynomials in one variable,
and I will discuss this as well as progress in the higher dimensional setting.
</td>
</tr>
<tr><td>15:00-16:00</td><td> <a href="http://www.math.uni.wroc.pl/~dobrowol/">Jan Dobrowolski</a> (Manchester)<br>
Title: <i>Some model theory of fields with commuting operators</i><br>
<span style="font-family: monospace;">Abstract</span>:  I will report on a joint work in progress with Omar Leon Sanchez,
in which we introduce a model-theoretic framework for
studying fields equipped with operators (associated to local algebras)
satisfying certain compatibility conditions. Examples falling into this
framework include commuting operators, Lie-commuting derivations,
iterative Hasse-Schmidt derivations, and, more generally, g-commuting
derivations for a finite group scheme g.
</td>
</tr>
<tr><td>16:00-16:30</td><td>Coffee</td>
</tr>
<tr><td>16:30-17:30</td><td>Problem Posing Session (<a href="LYMOTSproblems.pdf">Minutes of the Session</a>)<br>
</tr>
<tr><td>17:30</td><td> Pub (Sandbar)
</td></tr>
<tr><td>19:00</td><td> Dinner at <a href="https://thelounges.co.uk/navarro/#menu">Navarro</a>,
<a href="https://maps.app.goo.gl/pioHLphhUdCPF7YW9">Google Maps</a>
</td></tr>
</table>

<br>
<center>
<b>Friday, June 21</b>
</center>
<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> <a href="https://puzzledoyster.github.io/">Ming Ng</a> (Queen Mary)<br>
Title: <i>The Effective Topos May be Simple Unstable</i><br>
<span style="font-family: monospace;">Abstract</span>: Recent work has uncovered a fascinating connection
between model theory and category theory.
In 1982, Hyland found an effective embedding of the Turing Degrees into the
poset of Lawvere-Tierney topologies in the Effective Topos. In 2022,
Malliaris-Shelah provided an effective embedding of the Turing Degrees into Keisler's
Order on simple unstable theories. Leveraging both perspectives against each other opens up new
questions about the interactions between topology and logic, from the category-theoretic
side as well as the model-theoretic side. This talk will discuss some of these connections.
</td>
</tr>
<tr>
<td>12:00-13:00</td><td> <a href="">Anna De Mase</a> (Caserta)<br>
Title: <i>Relative model completeness of finitely ramified henselian valued fields with various value groups</i><br>
<span style="font-family: monospace;">Abstract</span>: A result by J. Derakhshan and A. Macintyre
states that the theory of a mixed characteristic henselian valued field
with finite ramification and a value group that is a Z-group is model complete
in the language of rings, provided the residue field's theory is also model complete
in the language of rings. In this talk, I will present an analogous result regarding
the relative model completeness of mixed characteristic henselian valued fields with finite
ramification, but with alternative value groups. Specifically, I will address the
case where the value group is an ordered abelian group with finite spines and, time permitting,
the case where the value group is elementarily equivalent to the lexicographic
sum of Z with a minimal positive element. In both scenarios, I will show
that the theory of the valued field is model complete in a one-sorted language
(an expansion of the language of rings), provided the theory of the residue field
is model complete in the language of rings.
</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-16:30</td><td>Problem Solving Session (<a href="LYMOTSproblems.pdf">Minutes of the Session</a>)<br></td></tr>

<tr><td>16:30-</td><td>Pub and dinner</td>
</tr>
</table>

<br>


<hr>


<h3 align="center">The 31<sup>st</sup> meeting will
take place on Monday, April 15<sup>th</sup>, 2024 in Burnley (Princess Way, Postcode: BB12 0EQ).</a></h3>
<!--<p align="center">
Speakers are
<a href="https://choum.net/~chris/page_perso/">Christian d'Elb&eacute;e</a>  (Leeds),
 <a href="https://eps.leeds.ac.uk/maths/pgr/8469/pietro-freni">Pietro Freni</a> (Leeds),
 <a href="https://sites.google.com/view/adele-padgett/home">Adele Padgett</a>  (McMaster) and
   <a href="Ricardo Palomino">Ricardo Palomino</a> (Manchester)
</p>-->

<b>Venue</b>:  Room C306, Burnley campus of UCLan (Princess Way, BB12 0EQ). Bring your University ID.
(We gather it is needed to access the cafeteria, because the building is connected to a college.) More details will be sent to all subscribers in the final announcement and final reminder before the meeting.


<br><br>
<!-- ======================================================================================================================= -->
<table width="80%" border="1" align="center">
<!-- -------------------------------------------------------------------------------------------------------- ARRIVAL -->
<tr><td>10:10-10:30</td><td>Arrival and Coffee </td>
</tr>
<!-- -------------------------------------------------------------------------------------------------------- TALK 1 -->
<tr><td>10:30-11:30</td><td><a href="https://choum.net/~chris/page_perso/">Christian d'Elb&eacute;e</a>  (Leeds)    <br>
Title: <i> On Wilson conjecture for Lie algebras      </i><br>
<span style="font-family: monospace;">Abstract</span>: Wilson conjecture states that every locally nilpotent
omega-categorical p-group is nilpotent. In this talk, we will present some connections between the analogous
of Wilson conjecture for Lie algebras and the work of Kostrikin and Zelmanov on the theory of n-Engel
Lie algebras  and the positive solution to the restricted Burnside problem.
</td>
</tr>
<!-- -------------------------------------------------------------------------------------------------------- TALK 2 -->
<tr><td>11:30-12:30</td><td> <a href="Ricardo Palomino">Ricardo Palomino</a> (Manchester)   <br>
Title: <i> Relative quantifier elimination for lattice-ordered modules of continuous semi-algebraic functions on a curve  </i><br>
<span style="font-family: monospace;">Abstract</span>: In the late 1980s, Shen and Weispfenning proved, via relative
quantifier elimination in a suitable 2-sorted language, that under a mild condition on a
divisible abelian lattice-ordered group G (that is, a divisible abelian group equipped with a lattice order
compatible with the group operation) of functions, the theory of G is completely determined by the theory
of a distributive lattice canonically associated to G. In this talk I will give the relevant context
and details of their result, to then explain how the ideas in their proof can be adapted to
lattice-ordered modules M of continuous semi-algebraic functions on a curve by enriching
their 2-sorted language with a new sort for a real closed valuation ring; as a consequence of the method,
decidability of M is obtained whenever the base field is a recursive real closed field.
</td>
</tr>
<!-- -------------------------------------------------------------------------------------------------------- LUNCH -->
<tr><td>12:30-14:15</td><td> Lunch</td>
</tr>
<!-- -------------------------------------------------------------------------------------------------------- TALK 3 -->
<tr><td>14:15-15:15</td><td> <a href="https://eps.leeds.ac.uk/maths/pgr/8469/pietro-freni">Pietro Freni</a> (Leeds)   <br>
Title: <i>   Weakly immediate types and spherical completions of o-minimal structures    </i><br>
<span style="font-family: monospace;">Abstract</span>:  Let T be an o-minimal theory expanding RCF and T_convex its expansion by a non-trivial T-convex valuation valuation ring. T_convex is complete and weakly o-minimal [4].
<br>
If T is power bounded, every model of T_convex has a spherically complete immediate extension [1]. This cannot happen if T is exponential [2].
<br>
In fact, when T is power bounded every extension minimally realizing a weakly immediate type is immediate (a restatement of the rv-property, [3], [5]). If T is exponential, this fails, but weakly immediate types are still completely determined by their restriction to the o-minimal reduct and do not force proper extensions of the residue field.
<br>
For lambda an uncountable cardinal, I define lambda-bounded wim-constructible extension as transfinite unions of a continuous chains of extensions built by considering at each successor step an extension minimally realizing a type given by an intersection of less than lambda many valuation balls in the previous extension.
<br>
Since wim-constructible extensions satisfy an amalgamation property, for every theory T of o-minimal fields and every uncountable cardinal lambda, every model E of T_convex has a lambda-spherically complete lambda-bounded wim-constructible extension which is unique up to a non unique isomorphism over E and embeds over E in every lambda-spherically complete extension of E.
<br>
[1] Elliot Kaplan. T-convex t-differential fields and their immediate extensions. Pacific Journal of Mathematics, 320(2):261–298, 2023<br>
[2] Franz-Viktor Kuhlmann, Salma Kuhlmann, and Saharon Shelah. Exponentiation in power series fields. Proceedings of the American Mathematical Society, 125(11):3177–3183, 1997<br>
[3] James Michael Tyne. T-levels and T-convexity. University of Illinois at Urbana-Champaign, 2003<br>
[4] Lou Van Den Dries and Adam H Lewenberg. T-convexity and tame extensions. The Journal of Symbolic Logic, 60(1):74–102, 1995.<br>
[5] Lou Van Den Dries and Patrick Speissegger. The field of reals with multisummable series and the exponential function. Proceedings of the London Mathematical Society, 81(3):513–565, 2000.
</td>
</tr>
<!-- -------------------------------------------------------------------------------------------------------- COFFEE and TEA -->
<tr><td>15:15-15:45</td><td> Coffee and Tea</td>
</tr>
<!-- -------------------------------------------------------------------------------------------------------- TALK 4 -->
<tr><td>15:45-16:45</td><td> <a href="https://sites.google.com/view/adele-padgett/home">Adele Padgett</a>  (McMaster)    <br>
Title: <i>O-minimal definitions of the complex Gamma and Riemann zeta functions</i><br>
<span style="font-family: monospace;">Abstract</span>: I will discuss work with P. Speissegger in which we prove
that the Gamma function and Riemann zeta function are o-minimal on certain unbounded complex domains.
</td>
</tr>
<!-- -------------------------------------------------------------------------------------------------------- PUB and DINNER -->
<tr><td>16:45-</td><td> Pub and dinner</td></tr>
</table>
<!-- ======================================================================================================================= -->
<br>


<hr>

<h3 align="center">The 30<sup>th</sup> meeting will
take place on Wednesday, January 24<sup>th</sup>, 2024 in Leeds.</a></h3>

<div align="center">
<b>Venue</b>: MALL, School of Mathematics, University of Leeds.
<!--<a href="https://www.leeds.ac.uk/campusmap">Campus Map</a>;-->
<a href="https://www.google.co.uk/maps/dir/Leeds+station,+New+Station+Street,+Leeds+LS1+5DL,+United+Kingdom/53.8056952,-1.5544439/@53.800519,-1.5599437,15z/data=!3m1!4b1!4m9!4m8!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476008!2d53.7948289!1m0!3e2?hl=en">
Walking from Leeds railway station to MALL, School of Mathematics</a>
</div>

<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td>
<td><a href="https://eps.leeds.ac.uk/maths/pgr/8676/aris-papadopoulos">Aris Papadopoulos</a> (Leeds)<br>
Title: <i>Zarankiewicz’s Problem and Model Theory</i><br>
<span style="font-family: monospace;">Abstract</span>: A shower thought that anyone interested in graph theory must
have had at some point in their lives is the following: `How “sparse" must a given graph be, if I know that it has
no “dense” subgraphs?’. This curiosity definitely crossed the mind of Polish mathematician K. Zarankiewicz,
who asked a version of this question formally in 1951. In the years that followed, many central
figures in the development of extremal combinatorics contemplated this problem, giving various kinds of answers.
Some of these will be surveyed in the first part of my talk.
<br>
So far so good, but this is a logic seminar and the title says the words “Model Theory"… In the second part of my talk,
I will discuss how the celebrated Szemerédi-Trotter theorem gave a starting point to the study of Zarankiewicz’s
problem in “geometric” contexts, and how the language of model theory has been able to capture exactly what these contexts are.
I will then ramble about improvements to the classical answers to Zarankiewicz’s problem,
when we restrict our attention to semilinear/semibounded o-minimal structures, Presburger arithmetic,
and various kinds of Hrushovski constructions.
<br>
The new results that will appear in the talk were obtained jointly with Pantelis Eleftheriou.
</td>
</tr>
<tr>
<td>12:00-13:00</td><td> <a href="https://personalpages.manchester.ac.uk/staff/shezad.mohamed/">Shezad Mohamed</a> (Manchester)<br>
Title: <i>The uniform companion for theories of difference large fields with free operators</i><br>
<span style="font-family: monospace;">Abstract</span>:
In 2005, Tressl showed that there is a theory of differential fields, called UC, such that whenever T
is a model complete theory of large fields, T + UC is the model companion of T + "differential fields".
This gave a uniform way of constructing model companions of differential fields, and
put many of the well-known examples of differential fields inside a common framework.
In this talk I will show how we can extend Tressl's result to the case of fields with
free operators—fields equipped with a homomorphism from the field to its tensor product
with some fixed algebra D. Fields with free operators have definable endomorphisms,
and thus constructing the uniform companion must be done relative to the underlying difference field.
We will introduce the necessary generalisations of field-theoretic notions to the difference case in order to facilitate this.
<br>

</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-15:30</td>
<td> <a href="https://www.imperial.ac.uk/people/david.evans">David Evans</a> (Imperial)<br>
Title: <i>Some questions on homogeneous structures</i><br>
<span style="font-family: monospace;">Abstract</span>:
I will discuss some questions about countable structures which are homogeneous in a finite relational
language and their automorphism groups. The questions - about closed normal subgroups,
weak elimination of imaginaries and reducts - are not new, but I want to discuss the
relationship between them and also their relationship to some other old
questions on finite covers and permutation modules.
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td><td><a href="https://eps.leeds.ac.uk/maths/staff/14204/dr-michael-wibmer">Michael Wibmer</a> (Leeds)<br>
Title: <i>Differential Galois groups</i><br>
<span style="font-family: monospace;">Abstract</span>: The absolute differential Galois group of a differential
field K is the automorphism group of the differential field extension of
K generated by all solutions of linear differential equations with coefficients
from K. We will discuss the structure of this group for K a one-variable function field.
This is based on joint work with A. Bachmayr, D. Harbater, J. Hartman and R. Feng.
</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td></tr>
</table>

<br>


<hr>


<h3 align="center">The 29<sup>th</sup> meeting will
take place on Tuesday, June 20<sup>th</sup>, 2023 in Manchester.</a></h3>


<center>
Venue: Room G.209 (ground floor) in the <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>.
<br>
Coffee will be served at the Atrium bridge (first floor of the Alan Turing building).
</center>

<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee at the Atrium Bridge (first floor of the Alan Turing building)</td>
</tr>

<tr><td>11:00-12:00</td><td><a href="http://home.mathematik.uni-freiburg.de/valentin/index-eng.html">Nadja Hempel</a> (Düsseldorf)<br>
Title:  <i>Pushing Properties for NIP Groups and Fields up the n-dependent hierarchy</i><br>
<span style="font-family: monospace;">Abstract</span>:
1-dependent theories, better known as NIP theories, are the first class of the strict hierarchy of n-dependent theories.
The random n-hypergraph is the canonical object which is n-dependent but not (n−1)-dependent.
We proved the existence of strictly n-dependent groups for all natural numbers n. On the other hand,
there are no known examples of strictly n-dependent fields and we conjecture that there aren't any.
We were interested which properties of groups and fields for NIP theories remain true in or can be generalized to the n-dependent context.
A crucial fact about (type-)definable groups in NIP theories is the absoluteness of their connected components.
Our first aim is to give examples of n-dependent groups and discuss a adapted version of absoluteness of the connected component.
Secondly, we will review the known properties of NIP fields and see how they can be generalized. (Joint work with Chernikov.)
</td>
</tr>


<tr><td>12:00-13:00</td><td><a href="https://www.maths.ox.ac.uk/people/jinhe.ye">Jinhe Ye</a> (Oxford)<br>
Title: <i>Curve-excluding fields</i><br>
<span style="font-family: monospace;">Abstract</span>:
Given $C$ a curve over $\mathbb{Q}$ with genus at least 2 and $C(\mathbb{Q})$ is empty,
the class of fields $K$ of characteristic 0 such that $C(K)=\emptyset$ has a model companion,
which we call CXF. Models of CXF have interesting combinations of properties.
For example, they provide an example of a model-complete field with unbounded Galois group,
answering a question of Macintyre negatively. One can also construct a model of
it with a decidable first-order theory that is not "large'' in the sense of Pop.
Algebraically, it provides a field that is algebraically bounded but not ``very slim''
in the sense of Junker and Koenigsmann. Model theoretically, we find a pure
field that is strictly $NSOP_4$.
</td>
</tr>


<tr><td>13:00-13:30</td><td> Problem session</td>
</tr>

<tr><td>13:30-14:30</td><td> Lunch</td>
</tr>

<tr><td>14:30-15:30</td><td>Problem session<br>
<!--Title: <i></i><br>
<span style="font-family: monospace;">Abstract</span>:-->
</td>
</tr>

<tr><td>15:30-16:00</td><td> Coffee and Tea at the Atrium Bridge (first floor of the Alan Turing building)</td>
</tr>
<tr><td>16:00-17:00</td><td>Problem session<br>
<!--Title: <i></i><br>
<span style="font-family: monospace;">Abstract</span>:-->
</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td></tr>
</table>

<br>



<hr>


<h3 align="center">The 28<sup>th</sup> meeting will
take place on Wednesday, March 29<sup>th</sup>, 2023 in Preston.</a></h3>

<center>
Venue: ABLT5 in the <a href="https://www.google.co.uk/maps/dir/Railway+Station,+Preston/Adelphi+Building,+Preston+PR1+7BQ/@53.7625344,-2.7110425,16z/data=!4m14!4m13!1m5!1m1!1s0x487b727bd07a7b83:0x4b3082178c2f9bff!2m2!1d-2.7069654!2d53.7573194!1m5!1m1!1s0x487b727133fe8295:0x7b82f048b550d85a!2m2!1d-2.7080241!2d53.7645171!3e2?hl=en">Adelphi Building</a>, UCLAN
</center>

<br>
<table width="80%" border="1" align="center">
<tr><td>10:45-11:15</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:15-12:15</td><td> <a href="">Gabriel Ng</a> (Manchester)<br>
Title: <i>Differentially Henselian Fields</i><br>
<span style="font-family: monospace;">Abstract</span>:
We say that a field equipped with a valuation and a derivation is differentially henselian
if it is henselian as a pure valued field, and the derivation satisfies a certain ‘genericity’ condition.
These are a special case of the topological fields with generic derivations as studied by Cubides Kovacsics,
Guzy and Point. We will prove an ‘existential lifting’ lemma, from which we will deduce a number of other lifting properties,
such as an Ax-Kochen/Ershov type result, and stable embeddedness results.
</td>
</tr>
<tr>
<td>12:15-13:15</td><td><a href="http://www.math.uni-konstanz.de/~bagayoko/">Vincent Bagayoko</a> (Konstanz)<br>
Title: <i>Growth order groups</i><br>
<span style="font-family: monospace;">Abstract</span>:
I will introduce an elementary class of totally ordered groups,
of which o-minimal geometry and differential ordered fields of generalized series
(transseries or hyperseries) provide natural examples.
</td>
</tr>
<tr><td>13:15-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-15:30</td><td> <a href="https://eps.leeds.ac.uk/maths/pgr/6224/ibrahim-mohammed">Ibrahim Mohammed</a> (Leeds)<br>
Title: <i>Various contractions arising in Natural Ways</i><br>
<span style="font-family: monospace;">Abstract</span>:
In the paper "Abelian Groups with Contractions", F.V Kuhlmann introduced the notion of contraction group.
They consist of an ordered abelian group along with a unary map which collapses archimedean classes to a single point.
The motivation behind them was to axiomatise the action of log on the value group of a non-standard model of R_exp,
however there are a few other natural ways in which contraction groups arise.
<br>
The first is the action of a hyperlogarithm (which can be thought of the composition of log \omega many times)
on the value group of a transexponential ordered field. The other is the action of the hyperlogaithmic
derivative on the same structure. In this talk I'll go through how contraction groups arise in these circumstances,
and state various model theoretic results concerning them.
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td><td><a href="https://eps.leeds.ac.uk/maths/staff/10344/sebastian-eterovic">Sebastian Eterovic</a> (Leeds)<br>
Title: <i>Likely Intersections</i><br>
<span style="font-family: monospace;">Abstract</span>:
 The past few years have seen many important results in Diophantine geometry concerning likely and unlikely intersections,
 and model theory has played a crucial role in this progress.
 In this talk I will introduce this topic and review some techniques from model
 theory that by now have become standard in the area. The main result I will present is a
 strong counterpart to the Zilber-Pink conjecture. Zilber-Pink predicts that if X is a proper
 subvariety of a special kind of variety S and X is not contained in a proper special subvariety of S,
 then the union of the unlikely intersections of X with the proper special subvarieties of S is not Zariski dense in X.
 We will see that the likely intersections of X (which are defined in a slightly more delicate way than one might naively expect)
 are Euclidean dense in X. This is joint work with Tom Scanlon.
</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td></tr>
</table>

<br>

<hr>

<h3 align="center">The 27<sup>th</sup> meeting will
take place on January 27<sup>th</sup>, 2023 in Manchester.</a></h3>


<center>
Venue: Frank Adams 1 in the
<a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>

<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> <a href="">Raymond McCulloch</a> (Manchester)<br>
Title: <i> Interdefinability of the exponential maps of abelian varieties</i><br>
<span style="font-family: monospace;">Abstract</span>: The model theory of $\mathbb{R}_{\exp}$ has been considered by model theorists
for several decades. The Weierstrass $\wp$-function, a meromorphic function associated to a complex lattice,
shares various properties in common with $\exp$ and its model theory has been considered by several authors.
In this talk I shall discuss a result on the definability of Weierstrass $\wp$-functions due to Jones, Kirby and Servi
before explaining how this may be extended to the exponential maps of abelian varieties. This is joint work with Gareth Jones and Jonathan Kirby.
</td>
</tr>
<tr>
<td>12:00-13:00</td><td> <a href="https://www.docenti.unina.it/giuseppina.terzo">Giuseppina Terzo</a> (Naples)<br>
Title: <i>Exponential ideals in an exponential polynomial ring</i><br>
<span style="font-family: monospace;">Abstract</span>: When we work with exponential polynomial rings over an exponential field some
classical results fail, as Hilbert’s Basis Theorem and Nullstellensatz.
We will present some results on exponential ideals in exponential rings,
in order to see if some weak version of Nullstellensatz holds.
Among E-ideals three categories stand out: E-prime ideals; E-ideals which are maximal
as ideals, which we will call “strongly maximal”; E-ideals which are maximals among E-ideals,
which we will call “E-maximal”. We want to study these three categories of E-ideals in an
exponential polynomial ring over an exponential domain. We show that, except for the obvious implications,
i.e. strongly maximal implies E-prime and E-maximal, the three notions are independent.
<br>
(Joint work with Paola D’Aquino and Antongiulio Fornasiero)

</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-15:30</td><td><a href="https://vahagn-aslanyan.github.io/">Vahagn Aslanyan</a> (Leeds)<br>
Title: <i>Existential Closedness and Zilber-Pink for the j-function with derivatives</i><br>
<span style="font-family: monospace;">Abstract</span>: I will discuss the Existential Closedness and Zilber-Pink
conjectures for the modular j-function together with its derivatives. The former is about solvability of systems
of equations involving j and its derivatives, and the latter is about unlikely intersections of algebraic varieties
with certain special varieties associated to j and its derivatives. I will then explain how these two conjectures are related,
and how that relation can be used to establish some partial results towards Zilber-Pink with Derivatives.
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td><td><a href="">Pablo Andújar Guerrero</a> (Leeds)<br>
Title: O-minimal definable topology<i></i><br>
<span style="font-family: monospace;">Abstract</span>: We explore the extend of o-minimality as a framework for general tame
topology, by addressing questions from set-theoretic topology and functional analysis in the context of
o-minimal definable topologies. In the first part of the talk, we address the 3-element basis conjecture
for uncountable first countable regular Hausdorff spaces, which states that it is consistent with ZFC
that all such spaces have a copy of size ℵ₁ of the reals with the euclidean, Sorgenfrey, or discrete topology.
We prove an o-minimal version of the conjecture. In the second part of the talk we present the result and
proof from functional analysis that a compact Hausdorff topological space is metrizable if and only if
the space of real valued continuous functions on it (with the uniform norm topology) is separable.
We investigate the strengths and shortcomings of o-minimality in adopting similar proof schemes to reach affineness results.
</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td></tr>
</table>

<br>

<hr>

<h3 align="center">The 26<sup>th</sup> meeting will be a joint two day meeting with SEEMOD and
will take place on June 28<sup>th</sup> and June 29<sup>th</sup> 2022 in Manchester.</a></h3>


<center>
Venue: Frank Adams 1 in the
<a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>

<!--<p align="center">Further details will be posted here soon.</p>-->
<br>

<br>

<center>
<b>Tuesday, June 28</b>
</center>
<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> <a href="https://www3.nd.edu/~apillay/">Anand Pillay</a> (Notre Dame)<br>
Title: <i>Groups definable in closed ordered differential fields</i><br>
<span style="font-family: monospace;">Abstract</span>: (joint with K. Peterzil and F. Point)
We prove that a finite dimensional group definable in a model of CODF definably embeds in a semialgebraic group.
The proof works in many contexts of a "nice" theory of fields equipped with a generic derivation.
</td>
</tr>
<tr>
<td>12:00-13:00</td><td> <a href="http://www.deaconlinkhorn.com">Deacon Linkhorn</a> (Manchester)<br>
Title: <i>Axiomatisations and model-completeness results for some linear orders in weak monadic second order logic</i><br>
<span style="font-family: monospace;">Abstract</span>:
I will give an overview of some results concerning the weak monadic second order (WMSO) theories of certain classes of linear orders.
In WMSO logic we have quantifiers ranging over the finite subsets of the universe,
though I will work in a first order setup which captures this (expansions of atomic distributive lattices).
In particular I will present results concerning the shared WMSO theory of finite linear orders,
and the WMSO theory of a dense linear order. In both cases an axiomatisation will be supplied,
and signatures suitable for a model-completeness result will be outlined. Time permitting,
I will also explain how to transfer the model-completeness result for the WMSO theory of a dense
linear order to the lattice of finite unions of closed intervals of a dense linear order.
</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-15:30</td><td>Student Presentations<br>
<table>
<tr><td>14.30-14.50&nbsp;&nbsp;</td><td>Ibrahim Mohammed&nbsp;&nbsp;</td><td> Quantifier Elimination for groups with multiple contractions</td></tr>
<tr><td>14.50-15.10&nbsp;&nbsp;</td><td>Kai Ino&nbsp;&nbsp;</td><td> Separably differentially closed fields</td></tr>
<tr><td>15.10-15.30&nbsp;&nbsp;</td><td>Paolo Marimon&nbsp;&nbsp;</td><td> Invariant Measures in omega-categorical Hrushovski constructions</td></tr>
</table>
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td><td>Student Presentations<br>
<table>
<tr><td>16.00-16.20&nbsp;&nbsp;</td><td>Gabriel Ng&nbsp;&nbsp;</td><td> Differentially Large Fields and Taylor Morphisms</td></tr>
<tr><td>16.20-16.40&nbsp;&nbsp;</td><td>Pietro Freni&nbsp;&nbsp;</td><td>Strong vector spaces</td></tr>
<tr><td>16.40-17.00&nbsp;&nbsp;</td><td>Andrew Harrison-Migochi&nbsp;&nbsp;</td><td>Tame Expansions of the Real Field with an Exponentially Transcendental Power Function </td></tr>
</table>
</td>
</tr>
<tr><td>17:00-</td><td> Pub</td></tr>
<tr><td>19:00-</td><td> Dinner at <a href="https://zoukteabar.co.uk/">ZOUK</a></td></tr>
</table>

<br>
<center>
<b>Wednesday, June 29</b>
</center>
<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> <a href="https://www.fim.uni-passau.de/en/professorship-mathematics/">Tobias Kaiser</a> (Passau)<br>
Title: <i>Classes of Functions definable in ℝ<sub>an,exp</sub></i><br>
<span style="font-family: monospace;">Abstract</span>: There is a strong dividing line for functions definable in the o-minimal structure ℝ<sub>an,exp</sub>,
the expansion of the real field by restricted analytic functions and the exponential function. This dividing
line originates from the latter. We consider respectively define natural intermediate classes of functions
as log-analytic or so-called restricted log-exp-analytic functions to focus on this dividing line. We discuss
various analytic properties for these classes. The key tool is given by preparation results.
(Joint work with Andre Opris)
</td>
</tr>
<tr>
<td>12:00-13:00</td><td> <a href="http://www1.maths.leeds.ac.uk/~pmtpe/">Pantelis Eleftheriou</a> (Leeds)<br>
Title: <i>Groups definable in the disjoint union of two structures</i><br>
<span style="font-family: monospace;">Abstract</span>:
We consider a group G=(G, ∙) definable in the disjoint union M
of two structures X₁ and X₂. We give an example of such G, with each
Xᵢ being o-minimal, which is not a direct product of Xᵢ-internal
groups, i=1,2. We prove that if M has NIP (not the independence
property), and G is abelian and has fsg (finitely satisfiable generics),
then G = A₁ ∙ A₂, where Aᵢ is an Xᵢ-internal subset of G. If,
moreover, each Xᵢ is o-minimal, we can get rid of the two assumptions
in G. (Joint work with A. Berarducci and M. Mamino.)

</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-15:30</td><td>Student Presentations<br>
<table>
<!--<tr><td>14.30-14.50&nbsp;&nbsp;</td><td>Calliope Ryan-Smith&nbsp;&nbsp;</td><td> Ramsey Theory of Shattering Sets</td></tr>-->
<tr><td>14.50-15.10&nbsp;&nbsp;</td><td>Mikolaj Widawski&nbsp;&nbsp;</td><td> Characterisations of differentially large fields</td></tr>
<tr><td>15.10-15.30&nbsp;&nbsp;</td><td>Aris Papadopoulos&nbsp;&nbsp;</td><td> Classes of (Relational) Structures without the Strict Order Property</td></tr>
</table>
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td><td>Student Presentations<br>
<table>
<tr><td>16.00-16.30&nbsp;&nbsp;</td><td>Shezad Mohamed&nbsp;&nbsp;</td><td>The Weil descent functor in the category of D-algebras</td></tr>
<tr><td>16.30-17.00&nbsp;&nbsp;</td><td>Ricardo Palomino&nbsp;&nbsp;</td><td>Relative Quantifier Elimination for the Module of Continuous Semi-Algebraic Functions on a Real Closed Field</td></tr>
</table>
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee and Tea</td>
</tr>
<tr><td>16:00-17:00</td><td>Student Presentations</td>
</tr>
</table>

<br>
<center>
<b>On June 30 and July 1 there will be
<a href="https://personalpages.manchester.ac.uk/staff/omar.sanchez/DMEday">A day and a half with Dixmier and Moeglin</a>
in Manchester.</b><br>
For further details visit the conference website: https://personalpages.manchester.ac.uk/staff/omar.sanchez/DMEday
</center>
<br>

<hr>


<h3 align="center">Program of the 25<sup>th</sup> meeting on Monday, March 28<sup>th</sup>, 2022 in Leeds</h3>

<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> Talk by <a href="https://lorna-gregory.netlify.app/">Lorna Gregory</a>.<br>
Title: <i>Model Theory of Modules over Prüfer Domains and Dimensions on Lattice Ordered Abelian Groups</i><br>
<span style="font-family: monospace;">Abstract</span>:
Much of the model theory of modules over a Prüfer domain R is captured by its value group, that is, the group of fractional ideals of
R ordered by reverse inclusion. This group is a lattice ordered abelian group and all lattice ordered abelian groups occur
as the value group of a Prüfer, or even Bézout, domain.
<br>
In this talk I will explain how the principal invariants of model theory of modules, m-dimension and breadth of the lattice of pp-formulae,
can be calculated (or bounded) for Prüfer domains using their value groups.
I will explain the intended meaning of these invariants and, if there is time, explain how to show that for Prüfer domains, they measure what they are supposed to measure.
</td>
</tr>
<tr><td>12:00-13:00</td><td> Question proposal session by
<a href="http://www.math.uni.wroc.pl/~dobrowol/">Jan Dobrowolski</a>,
<a href="https://lorna-gregory.netlify.app/">Lorna Gregory</a> and
<a href="https://eps.leeds.ac.uk/maths/staff/4058/dr-vincenzo-l-mantova">Vincenzo Mantova</a>.
</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-17:00</td><td> Question answer session and discussion</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td>
</tr>
</table>

<br>
<div align="center">
<b>Venue</b>: MALL, School of Mathematics, University of Leeds.
<a href="https://www.leeds.ac.uk/campusmap">Campus Map</a>;
<a href="https://www.google.co.uk/maps/dir/Leeds+station,+New+Station+Street,+Leeds+LS1+5DL,+United+Kingdom/53.8056952,-1.5544439/@53.800519,-1.5599437,15z/data=!3m1!4b1!4m9!4m8!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476008!2d53.7948289!1m0!3e2?hl=en">
Walking from Leeds railway station to MALL, School of Mathematics</a>
</div>
<br>

<hr>

<h3 align="center">Program of the 24<sup>th</sup> meeting on Wednesday, January 5<sup>th</sup>, 2022 on ZOOM</h3>

<h5 align="center">The meeting will be 14.00-16.00 (<a href="https://www.timeanddate.com/worldclock/converter.html?p1=302">British Summer Time</a>).
If you want to participate in this meeting, please obtain your ZOOM link
 <a href="https://universityofleeds.zoom.us/meeting/register/tZwuceivqTMqGNcwvby0F-Bc6ebOT497MHAN">here</a> (even if you are on the mailing list).
</h5>


<table width="90%" border="1" align="center">
<tr>
<td align="center">13.50</td>
<td>Start of the Zoom meeting</td>
<td></td>
</tr>

<tr>
<td align="center">14.00-14.50</td>
<td><b><a href="https://www.uni-muenster.de/FB10srvi/persdb/MM-member.php?id=1284">Martin Bays</a></b> (Univerität Münster)</td>
<td><i>Elekes-Szabó, weak general position, and generic nilprogressions</i><br>
<span style="font-family: monospace;">Abstract</span>:  By the Elekes-Szabó theorem, any ternary algebraic relation in characteristic 0
which has asymptotically large intersections with products of finite sets in "general position" must be, up to finite correspondences,
the graph of addition in an abelian algebraic group. I will discuss some first steps towards understanding what happens when we try
to relax this general position hypothesis, which in model theoretic terms is a kind of minimality. I will concentrate on the case
that we already know the relation to be the graph of multiplication in an algebraic group, where (via Balog-Szemerédi-Gowers-Tao)
one is really talking about the existence of approximate subgroups in some sort of general position. Our main result is that for a
certain natural weak notion of general position, this precisely characterises nilpotence of the group. The proof involves a generic
Mordell-Lang result for arbitrary commutative algebraic groups.
<br>
This is joint work with Jan Dobrowolski and Tingxiang Zou.

</td>
</tr>

<tr>
<td align="center">15.00-15.50</td>
<td><b><a href="https://www.nramseymath.com/">Nicholas Ramsey</a></b> (UCLA)</td>
<td><i>Binarity, Treelessness, and Generic Stability</i><br>
<span style="font-family: monospace;">Abstract</span>: A theory T is called binary if any two tuples have the same type
if and only if all corresponding subtuples of length 2 have the same type.
With this strong restriction on theories, it turns out that certain classification-theoretic dividing lines collapse:
for example, we show that a binary NSOP_1 theory is simple, and a binary NSOP_3 theory is NTP_1.
Motivated by these results, we develop the basics of neostability theory for the broader category of treeless theories.
We show such theories come equipped with a natural notion of independence, defined in terms of generically
stable partial types, which is meaningful in both simple and NIP theories.  This is joint work with Itay Kaplan and Pierre Simon.
</td>
</tr>
</table>
<br>



<hr>

<h3 align="center">Program of the 23<sup>rd</sup> meeting on Tuesday, June 8<sup>th</sup>, 2021 on ZOOM</h3>

<h5 align="center">The meeting will be 15.00-18.00 (<a href="https://www.timeanddate.com/worldclock/converter.html?p1=302">British Summer Time</a>).
If you want to participate in this meeting, please
register <a href="https://universityofleeds.zoom.us/meeting/register/tZYtfuCpqD4qE9fErIvyd5oY87--PD82vH3O">here</a> (even if you are on the mailing list).
You will then receive a ZOOM link in your email.
</h5>


<table width="90%" border="1" align="center">
<tr>
<td align="center">14.50</td>
<td>Start of the Zoom meeting</td>
<td></td>
</tr>

<tr>
<td align="center">15.00-15.50</td>
<td><b><a href="https://math.sun.ac.za/boxall/">Gareth Boxall</a></b> (Stellenbosch University)</td>
<td><i>Some finiteness results concerning points on a curve with a power on a curve</i><br>
<span style="font-family: monospace;">Abstract</span>:
<p>Let <span class="math inline"><em>C</em><sub>1</sub>, <em>C</em><sub>2</sub> ⊆ 𝔾<sub><em>m</em></sub><sup><em>N</em></sup>(ℂ)</span> be geometrically irreducible closed algebraic curves, with <span class="math inline"><em>N</em> ≥ 3</span>. Suppose <span class="math inline"><em>C</em><sub>1</sub></span> is not contained in an algebraic subgroup of <span class="math inline">𝔾<sub><em>m</em></sub><sup><em>N</em></sup>(ℂ)</span> of dimension <span class="math inline">1</span> and <span class="math inline"><em>C</em><sub>1</sub> ∪ <em>C</em><sub>2</sub></span> is not contained in an algebraic subgroup of <span class="math inline">𝔾<sub><em>m</em></sub><sup><em>N</em></sup>(ℂ)</span> of dimension <span class="math inline">2</span>. It is a conjecture that at most finitely many points <span class="math inline"><em>x</em> ∈ <em>C</em><sub>1</sub></span> have the property that there is a positive integer <span class="math inline"><em>n</em></span> such that <span class="math inline"><em>x</em><sup><em>n</em></sup> ∈ <em>C</em><sub>2</sub></span> and <span class="math inline">[<em>n</em>]<em>C</em><sub>1</sub> ⊈ <em>C</em><sub>2</sub></span>, where <span class="math inline">[<em>n</em>]<em>C</em><sub>1</sub> = {<em>x</em><sup><em>n</em></sup> : <em>x</em> ∈ <em>C</em><sub>1</sub>}</span>. We prove some special cases of this conjecture. We build on work done by Bays and Habegger <span class="citation" data-cites="BH">[3]</span> in the case where <span class="math inline"><em>C</em><sub>1</sub> = <em>C</em><sub>2</sub></span> and make use of a height bound of Amoroso, Masser and Zannier <span class="citation" data-cites="AMZ">[1]</span>. We also apply work of Bays, Kirby and Wilkie <span class="citation" data-cites="BKW">[2]</span> which gave an analogue of Schanuel’s conjecture for the operation of raising to an exponentially transcendental power.</p>
<div class="thebibliography">
<p>[1] Amoroso, F., Masser, D. and Zannier, U., Bounded height in pencils of finitely generated subgroups, <span><em>Duke Math. J.</em></span> 166 (no. 13): 2599–2642, 2017.</p>
<p>[2] Bays, M., Kirby, J. and Wilkie, A., A Schanuel property for exponentially transcendental powers, <span><em>Bull. London Math. Soc.</em></span> 42 (no. 5): 917–922, 2010.</p>
<p>[3] Bays, M. and Habegger, P., A note on divisible points of curves, <span><em>Trans. Amer. Math. Soc.</em></span> 367: 1313–1328, 2015.</p>
</div>
</td>
</tr>

<tr>
<td align="center">16.00-16.50</td>
<td><b><a href="https://sites.google.com/wellesley.edu/alexiblockgorman/home">Alexi Block Gorman</a></b> (University of Illinois at Urbana-Champaign)</td>
<td><i>Definability on the Reals from Büchi Automata</i><br>
<span style="font-family: monospace;">Abstract</span>:
Büchi automata are the natural analogue of finite automata in the context of infinite strings (indexed by the natural numbers)
on a finite alphabet. We say a subset X of the reals is r-regular if there is a Büchi automaton that accepts (one of)
the base-r representations of every element in X, and rejects the base-r representations of each element in its complement.
These sets often exhibit fractal-like behavior—e.g., the Cantor set is 3-regular. There are remarkable connections in logic to
Büchi automata, particularly in model theory. In this talk, I will give a characterization of when the expansion of the real
ordered additive group by a predicate for a closed r-regular subset of [0,1] is model-theoretically tame (d-minimal, NIP, NTP2).
Moreover, I will discuss how this coincides with geometric tameness, namely trivial fractal dimension.  This will include a
discussion of how the properties of definable sets vary depending on the properties of the Büchi automaton that recognizes the predicate subset.
</td>
</tr>

<tr>
<td align="center">17.00-17.50</td>
<td><b><a href="https://www.math.uci.edu/~ewalsber//">Erik Walsberg</a></b> (University of California, Irvine)</td>
<td><i>Largeness, the &#233;tale open topology, and tame topology of definable sets</i><br>
<span style="font-family: monospace;">Abstract</span>: Definable sets in algebraically, real, and p-adically closed fields are all well-behaved
with respect to the Zariski, order, and valuation topologies,
respectively. In recent work with Will Johnson, Minh Chieu Tran, and Jinhe (Vincent) Ye,
we have introduced the &#233;tale open topology over an arbitrary field K. This agrees with the Zariski, order, valuation topology
over an algebraically, real, p-adically closed field, respectively.
More recent work with Jinhe suggests that definable sets in basically all known model-theoretically tame
perfect fields are well-behaved with respect to the &#233;tale open topology.
I will discuss this, assuming minimal background from algebraic geometry.
</td>
</tr>

<tr>
<td align="center">18.00-</td>
<td>Logic Pub</td>
<td></td>
</tr>
</table>
<br>


<hr>



<h3 align="center">Program of the 22<sup>nd</sup> meeting on Tuesday, January 12<sup>th</sup>, 2021 on ZOOM</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">8.50</td>
<td>Start of the Zoom meeting</td>
<td></td>
</tr>

<tr>
<td align="center">9.00-9.50</td>
<td><b><a href="https://www.massey.ac.nz/massey/expertise/profile.cfm?stref=056250">Annalisa Conversano</a></b> (Massey University Auckland)</td>
<td><i>Nilpotent groups definable in o-minimal structures</i><br>
<span style="font-family: monospace;">Abstract</span>: Many authors in the past thirty years have shown strong analogies between groups
definable in o-minimal structures and real Lie groups, especially in the compact case. For nilpotent groups, not necessarily definably compact,
it is possible to find strong similarities even with the smaller class of real algebraic groups.
Some recent results about this analogy will be presented in this talk, including the fact that linear algebraic
groups are the only nilpotent Lie groups that can be defined in an o-minimal expansion of the real field.
</td>
</tr>

<tr>
<td align="center">10.00-10.50</td>
<td><b><a href="https://mathematics.huji.ac.il/people/christian-delbee">Christian d'Elb&#233e </a></b> (Hebrew University of Jerusalem)</td>
<td><i>Title: Dp-minimal integral domains.</i><br>
<span style="font-family: monospace;">Abstract</span>:  (joint with Yatir Halevi) As expected from the classification of dp-minimal fields,
dp-minimal integral domains are close to be valuation domains, but not always. The are local, divided in the sense of Akiba,
and every localisation at a non-maximal prime ideal is a valuation domain. Furthermore, a dp-minimal integral domain is a valuation ring
if and only if its residue field is infinite or its residue field is finite and its maximal ideal is principal. I will present these results
as well as some examples of dp-minimal domains which are not valuation domains. If time allows it, I will also talk about a
generalisation of a result of Echi and Khalfallah on the prime spectrum of the ring of bounded elements of the hyperreals.
</td>
</tr>

<tr>
<td align="center">11.00-11.50</td>
<td><b><a href="https://www.uni-muenster.de/FB10/Service/show_perspage.shtml?id=1516">Tingxiang Zou</a></b> (University of Münster)</td>
<td><i>Title: Geometric random graph</i><br>
<span style="font-family: monospace;">Abstract</span>: Geometric random graphs are graphs on a countable dense set of some
underlying metric space such that locally in any ball of radius one, it is a random graph. The geometric random graphs on ℝⁿ
and on circles have been studied by probabilists and graph theorists. In this talk we will present some model theoretic views.
In particular, we will show that under some mild assumptions, the geometric random graphs based on a fixed metric space will
have the same theory. We will also talk about some geometric properties of the underlying metric space that can be recovered
from the graphs.  This is a work in progress joint with Omer Ben-Neria and Itay Kaplan.
</td>
</tr>

<tr>
<td align="center">12.00-</td>
<td>Logic Lunch</td>
<td></td>
</tr>
</table>
<br>

<h3 align="center">The meeting will be 9.00-12.00 (<a href="https://www.timeanddate.com/worldclock/converter.html?p1=302">UK-time</a>).
We will send the ZOOM link to the LYMoTS mailing list before the meeting.
If you are not on that list and only what to join this meeting, please enter your email
<a href="https://forms.office.com/Pages/ResponsePage.aspx?id=qO3qvR3IzkWGPlIypTW3y-DcdhvscytHluHr_H7RAVdUMFlITlBTUDVVV1g5T0NPUzFMM0FKRjBMRS4u">here</a>.
</h3>


<hr>


<h3 align="center">Program of the 21<sup>st</sup> meeting on Monday, June 29<sup>th</sup>, 2020 on ZOOM</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">14.50</td>
<td>Start of the Zoom meeting</td>
<td></td>
</tr>

<tr>
<td align="center">15.00-15.50</td>
<td><b><a href="https://pentagono.uniandes.edu.co/~aberenst/english.html">Alexander Berenstein</a></b> (Universidad de los Andes)</td>
<td><i>Title: Expansions of geometric theories as measurable structures</i><br>
<span style="font-family: monospace;">Abstract</span>: We say that a theory T is geometric if for any model $M\models T$ the algebraic closure satisfies the exchange
property and T eliminates the quantifier $\exists^{\infty}$. Examples of these theories include SU-rk one theories and dense o-minimal theories.
In this talk I will present the basic properties of these theories and some well known expansions like H-structures and lovely pairs.
We will consider the special case where the underlying theory is measurable (in the sense of Macpherson and Steinhorn) of
SU-rk one. Under these assumptions, the expansion as an H-structure can be studied as a generalized measurable structure
whose dimension has values in $\omega^2$. This is joint work with García and Zou.
</td>
</tr>

<tr>
<td align="center">16.00-16.50</td>
<td><b><a href="https://www.dpmms.cam.ac.uk/~gc610/">Gabriel Conant</a></b> (Cambridge)</td>
<td><i>Title: NIP approximate groups and arithmetic regularity</i><br>
<span style="font-family: monospace;">Abstract</span>: I will present recent work with Anand Pillay on the structure of finite approximate groups satisfying a
local NIP assumption. Our results can be seen as a unification of work of Breuillard,
Green, and Tao on the structure theory of approximate groups, and the model-theoretic study of "tame” arithmetic regularity.
</td>
</tr>

<tr>
<td align="center">17.00-17.50</td>
<td><b><a href="https://vinv.ucr.ac.cr/sigpro/web/researchers/112090158">Samaria Montenegro Guzman</a></b> (Universidad de Costa Rica)</td>
<td><i>Title: Definable groups in PRC fields</i><br>
<span style="font-family: monospace;">Abstract</span>: This is a joint work with Alf Onshuus and Pierre Simon.
We will study the class of pseudo real closed fields (PRC-fields) from a model theoretical point of view. PRC fields were introduced by Prestel and Basarav as a generalization of real closed fields and pseudo algebraically closed fields, where we admit having several orders.
We know that the complete theory of a bounded PRC field (i.e., with finitely
many algebraic extensions of degree m, for each m > 1) is NTP2 and we have a good description of forking.<br>
In this talk we will focus in the groups with f-generic types definable in bounded PRC fields. The main theorem is that such a group is isogeneous with a finite index subgroup of a quantifier-free definable groups. This generalizes similar results proved by Hrushovski and Pillay for (not necessarily f-generic) groups definable in both pseudo finite fields and real closed fields.
</td>
</tr>

<tr>
<td align="center">18.00-</td>
<td>Logic Pub</td>
<td></td>
</tr>
</table>
<br>

<h3 align="center">The meeting will be 15.00-18.00 (UK-time).
We will send the ZOOM link to the LYMoTS mailing list before the meeting.
If you are not on that list and only what to join this meeting, please enter your email <a href="https://forms.office.com/Pages/ResponsePage.aspx?id=qO3qvR3IzkWGPlIypTW3y-DcdhvscytHluHr_H7RAVdUMjkzWElPMEpQMEhaSkFHRUdYREo0TlhWTS4u">here</a>.
</h3>

<hr>


<h3 align="center">Program of the 20<sup>th</sup> meeting on Saturday February 22<sup>nd</sup>, 2020 in Preston</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>

<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="https://isabelmueller.weebly.com/">Isabel M&uuml;ller</a></b> (Imperial)</td>
<td><i>Stationary Independence and Symmetric Indivisibility</i><br>
<span style="font-family: monospace;">Abstract</span>:
In 2012 Tent and Ziegler introduced the notion of a Stationary Independence Relation (SIR) and used this tool to study the normal subgroup structure of homogeneous structures.  In 2016, we used the existence of an SIR to establish the universality of automorphism groups of the corresponding structures. Recently, in his PhD thesis, Meir introduced and studied lexicographic products of relational first order structures to answer questions about symmetric indivisibility.
In this talk, we will introduce the notions and results mentioned above, show how they can be combined and state some open questions around the area. This is work in progress with Nadav Meir.
</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="https://eps.leeds.ac.uk/maths/pgr/5534/bea-adam-day">Bea Adam-Day</a></b> (Leeds)</td>
<td><i>Membership Graphs of Models of Anti-Foundation</i><br>
<span style="font-family: monospace;">Abstract</span>:
It is known that if we take a countable model of ZFC and symmetrise the membership relation, then we obtain the Random Graph. It turns out that doing so in Anti-Foundational set theory yields the ``Random Loopy Graph'': the Fra\"iss\'e limit of finite graphs with self-edges. However, if one instead considers the \emph{double-membership relation}, $x\in y\in x$, then the resulting graph is much more complicated. I will discuss properties of these graphs and their theories, presenting some results from two papers, joint with  Peter Cameron and with John Howe and Rosario Mennuni.
</td>
</tr>

<tr>
<td align="center">13.00-14.30</td>
<td colspan="2"><b>Lunch</b></td>
</tr>

<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="https://personalpages.manchester.ac.uk/staff/Gareth.Jones-3/index.php">Gareth Jones</a></b> (Manchester)</td>
<td><i>Powers are easy to avoid</i><br>
<span style="font-family: monospace;">Abstract</span>:
Suppose that a set is definable in the expansion of the real field by restricted analytic functions, and
is also definable in the expansion of the real field by the restricted exponential function
together with all real power functions. Then the set is definable using just the restricted
exponential function. So additional exponents can be avoided. I will discuss the general
result behind this, and how it can be seen as a polynomially bounded version of an old conjecture
of van den Dries and Miller. This is joint work with Olivier Le Gal.
</td>
</tr>

<tr>
<td align="center">15.30-16.00</td>
<td colspan="2"><b>Coffee</b></td>
</tr>

<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://anscombe.sdf.org/">Sylvy Anscombe</a></b> (UCLan)</td>
<td><i>A newish view of Cohen rings, complete discrete valuation rings, and NIP</i><br>
<!--<span style="font-family: monospace;">Abstract</span>:-->
</td>
</tr>

<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: Harrington Building, room HA320 (on the third floor); walking directions from the railway station may be found
<a href="https://goo.gl/maps/Nma6A3bYXS4NbwSa9">here</a>. For those who want parking, please let
Davide Penazzi ( DPenazzi@uclan.ac.uk ) know.
</center>
<br>

<hr>

<h3 align="center">Program of the 19<sup>th</sup> meeting on November 30<sup>th</sup>, 2019 in Manchester</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>

<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="http://www.math.uni.wroc.pl/~dobrowol/">Jan Dobrowolski</a></b> (Leeds)</td>
<td><i>Elementary Equivalence Theorem for pseudo algebraically closed structures</i><br>
<span style="font-family: monospace;">Abstract</span>
We generalise a well-known theorem saying that two PAC fields are elementarily equivalent if a suitable
isomorphism of their Galois groups exists, to the context of pseudo algebraically closed structures.
This is a joint work with D. Hoffmann and J. Lee.
</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="http://wwwf.imperial.ac.uk/~nmeir/">Nadav Meir</a></b> (Imperial)</td>
<td><i>Pseudo-finite sets, pseudo-o-minimality</i><br>
<span style="font-family: monospace;">Abstract</span>:
Given a language L, the class of o-minimal L-structures is not elementary, e.g., an ultraproduct
of o-minimal structures need not be o-minimal. This fact gives rise to the following notion,
introduced by Hans Schoutens: Given a language L, an L-structure is pseudo-o-minimal if it
satisfies the common theory of o-minimal L-structures. Of particular importance in pseudo-o-minimal
structures are pseudo-finite sets. A definable set in an ordered structure is pseudo-finite
if it is closed, bounded and discrete. Many results from o-minimality translate to
pseudo-o-minimality by replacing finite with pseudo-finite. We will review the key role
that pseudo-finite sets play in pseudo-o-minimality, as well as other first-order properties
of o-minimality such as definable completeness* and local o-minimality**. Finally, we will
see how pseudo-finite sets can be used to answer two questions by Schoutens, one of them is
whether there is an axiomatization of pseudo-o-minimality by first-order conditions on
one-variable formulae only. This also partially answers a conjecture by Antongiulio Fornasiero.<br>

&nbsp;&nbsp;&nbsp;&nbsp;* An ordered structure is definably complete if every bounded definable subset has a supremum.<br>
&nbsp;&nbsp;&nbsp;&nbsp;** An ordered structure is locally o-minimal if, for every definable subset D and every point x, there is an interval I containing x such that the intersection of D and I is a finite union of intervals and points.

</td>
</tr>

<tr>
<td align="center">13.00-14.30</td>
<td colspan="2"><b>Lunch</b></td>
</tr>

<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="https://physicalsciences.leeds.ac.uk/staff/1824/francesco-parente">Francesco Parente</a></b> (Leeds)</td>
<td><i>Saturated Boolean ultrapowers, Keisler’s order, and universality of forcing extensions</i><br>
<span style="font-family: monospace;">Abstract</span>:
In this talk, I will discuss some recent results at the interface between model theory and set theory. The first part will be concerned with model-theoretic properties of ultrafilters in the context of Keisler’s order. I will use the framework of ‘separation of variables’, recently developed by Malliaris and Shelah, to provide a new characterization of Keisler’s order in terms of saturation of Boolean ultrapowers. Furthermore, I will show that good ultrafilters on complete Boolean algebras are precisely the ones which capture the maximum class in Keisler’s order, answering a question posed by Benda in 1974.
<br>
&nbsp;&nbsp;&nbsp;In the second part of the talk, I will report on joint work with Matteo Viale in which we apply the above results to the study of models of set theory. In particular, our work aims at understanding the universality properties of forcing extensions. To this end, we analyse Boolean ultrapowers of $H_{\omega_1}$ in the presence of large cardinals and give a new interpretation of Woodin’s absoluteness results in this context.

</td>
</tr>


<tr>
<td align="center">15.30-16.00</td>
<td colspan="2"><b>Coffee</b></td>
</tr>

<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="https://physicalsciences.leeds.ac.uk/staff/58/dr-vincenzo-l-mantova">Vincenzo Mantova</a></b> (Leeds)</td>
<td><i>Some unconditional results on exponential-algebraic closure</i><br>
<span style="font-family: monospace;">Abstract</span>
TBA
</td>
</tr>

<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: Frank Adams 1 in the
<a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>
<br>


<hr>
<br>

<h3 align="center">Program of the 18<sup>th</sup> meeting on Saturday, June 8<sup>th</sup>, 2019 in Preston</h3>

<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> Talk by <a href="http://www.math.uni.wroc.pl/~pkowa/english.html">Piotr Kowalski</a>.<br>
Title: <i>Model theory of free operators in positive characteristics</i><br>
<span style="font-family: monospace;">Abstract</span>: This is joint work with Özlem Beyarslan, Daniel Hoffmann and Moshe Kamensky.
We give algebraic conditions about a finite commutative algebra B over a field of positive characteristic, which are equivalent to the companionability of the theory of fields with ``B-operators'' (i.e. the operators coming from homomorphisms into tensor products with B). The notion of a B-operator includes derivations, endomorphisms and (truncated, non-iterative) Hasse-Schmidt derivations.
We show that, in the most interesting case of a local B, these model companions admit quantifier elimination in the ``smallest possible'' language and they are strictly stable. We also describe the forking relation there.
</td>
</tr>
<tr><td>12:00-13:00</td><td> Question proposal session</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-17:00</td><td> Question answer session and discussion</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td>
</tr>
</table>
<p align="center">Venue: <a href="https://www.google.co.uk/maps/place/53%C2%B045'42.4%22N+2%C2%B042'31.2%22W/@53.7617862,-2.7108557,17z/data=!3m1!4b1!4m6!3m5!1s0x0:0x0!7e2!8m2!3d53.7617832!4d-2.7086672?hl=en&authuser=0">Foster Building</a>, lecture theatre, UCLAN.
The campus map can be found <a href="https://www.uclan.ac.uk/visit/assets/preston_city_campus_map.pdf">here</a>.</p>
<br>

<hr>

<h3 align="center">Program of the 17<sup>th</sup> meeting on March 2<sup>nd</sup>, 2019 in Manchester</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>

<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="http://www.maths.manchester.ac.uk/people/staff/profile/?ea=ulla.karhumaki&pg=1">Ulla Karhumaki</a></b> (Manchester)</td>
<td><i>Definably Simple Stable Groups with Finitary Groups of Automorphisms</i><br>
<span style="font-family: monospace;">Abstract</span>
We prove that infinite definably simple locally finite groups of finite centraliser dimension
are simple groups of Lie type over locally finite fields. Then, we axiomatise some of the key
properties of Frobenius maps under the name of finitary automorphism groups.
This allows us to classify definably simple stable groups in the specific case
when they admit such automorphism group.
</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="http://www.cantab.net/users/jonathankirby/">Jonathan Kirby</a></b> (University of East Anglia)</td>
<td><i>Existentially closed exponential fields</i><br>
<span style="font-family: monospace;">Abstract</span>:
We characterise the existentially closed models of the theory of exponential fields.
They do not form an elementary class, but can be studied using positive logic. We find the
amalgamation bases and characterise the types over them. We define a notion of independence
and show that independent systems of higher dimension can also be amalgamated. We extend some
notions from classification theory to positive logic and position the category of existentially
closed exponential fields in the stability hierarchy as NSOP_1.
This is joint work with Levon Haykazyan
</td>
</tr>

<tr>
<td align="center">13.00-14.30</td>
<td colspan="2"><b>Lunch</b></td>
</tr>

<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="">Alexander Antao</a></b> (Manchester)</td>
<td><i>Partial Skolemization of the real exponential ordered field</i><br>
<span style="font-family: monospace;">Abstract</span>:
 A programme of model theory is finding "natural'" mathematical structures with the properties of quantifier elimination, or the next best thing, model completeness. Some examples expanding the set of reals:
<ul>
  <li>  the real ordered set has quantifier elimination</li>
  <li>  the real ordered field has quantifier elimination (Tarski-Seidenberg)</li>
   <li> the expansion of the real ordered field by the exponential function does not have quantifier elimination (Osgood) but has model completeness (Wilkie)</li>
</ul>

Any structure can be Skolemized to obtain a structure which has quantifier elimination. In the final example above, can we achieve this by adding in only ``a few'' of the Skolem functions? Made precise, does the expansion of the real ordered field by the exponential function and the Z-semi-algebraic functions have quantifier elimination? We consider this open problem in this talk.
</td>
</tr>


<tr>
<td align="center">15.30-16.00</td>
<td colspan="2"><b>Coffee</b></td>
</tr>

<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://personalpages.manchester.ac.uk/staff/omar.sanchez/">Omar León Sánchez</a></b> (Manchester)</td>
<td><i>Isolated types in totally transcendental theories</i><br>
<!--<span style="font-family: monospace;">Abstract</span>:-->
</td>
</tr>

<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: Frank Adams 1 in the
<a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>
<br>



<hr>


<h3 align="center">Program of the 16<sup>th</sup> meeting on Saturday, December 1<sup>st</sup>, 2018 in Leeds</h3>

<div align="center">
<b>Venue</b>: MALL 1, School of Mathematics, University of Leeds.
<a href="http://www.leeds.ac.uk/site/custom_scripts/campus_map.php">Campus Map</a>;
<a href="https://www.google.co.uk/maps/dir/Leeds+station,+New+Station+Street,+Leeds+LS1+5DL,+United+Kingdom/53.8056952,-1.5544439/@53.800519,-1.5599437,15z/data=!3m1!4b1!4m9!4m8!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476008!2d53.7948289!1m0!3e2?hl=en">
Walking from Leeds railway station to MALL, School of Mathematics</a>
</div>
<br>
<table width="80%" border="1" align="center">
<!--<tr>
<td align="center">10.30<br>-<br>11.00</td>
<td>Arrival and coffee will be in the Physics Research Deck.</td>
<td></td>
</tr>
<tr>-->
<td align="center">11.00<br>-<br>12.00</td>
<td><b><a href="http://www.maths.manchester.ac.uk/people/staff/profile/?ea=harry.schmidt">Harry Schmidt</a></b> (Manchester)</td></td>
<td><i>Mahler functions and Manin-Mumford for $G_m^n$</i>
<br>
<span style="font-family: monospace;">Abstract</span>:
I will report on work in progress on connections between algebraic independence of certain Mahler functions and the Manin-Mumford conjecture for the multiplicative group.
</td>
</tr>
<tr>
<td align="center">12.00<br>-<br>13.00</td>
<td><b>Tom Kirk</b> (UCLan)</td>
<td><i>Definable Topological Dynamics in Metastable Theories.</i><br>
<span style="font-family: monospace;">Abstract</span>:
We consider a dynamical system where a definable group $G$ acts on the space of complete types $S_{G}(M)$.
Specifically, we will take $G$ to be an affine algebraic group definable in a metastable theory and consider the minimal ideals of this action.
We give a full description for the Minimal Flows, and Ellis Group, of $SL_2(\mathbb{C}((t)))$, and note that this is not isomorphic to $G/G^{00}$;
providing a negative answer as to whether metastability is a suitable weakening of a since disproven conjecture of Newelski.
Further, we discuss recent work in $ACVF$ where $G$ admits a stably dominated / $fsg$
group decomposition (possibly with non-trivial intersection) and give a description of the Ellis Group in this setting.
</td>
</tr>
<tr>
<td align="center">13.00<br>-<br>14.30</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td align="center">14.30<br>-<br>15.30</td>
<td><b><a href="http://www.juliawolf.org/index.shtml"> Julia Wolf</a></b> (Cambridge)</td>
<td><i>The structure of stable sets in finite abelian groups.</i><br>
<span style="font-family: monospace;">Abstract</span>:
We shall begin by explaining the idea behind the so-called "arithmetic regularity lemma" pioneered by Green, which is a group-theoretic
analogue of Szemer&#233;di's celebrated regularity lemma for graphs with wide-ranging applications.
We will then describe recent joint work with Caroline Terry (University of Chicago),
which shows that under the natural model-theoretic assumption of stability the conclusions of
the arithmetic regularity lemma can be significantly strengthened, leading to a characterisation of
stable subsets of finite abelian groups. In the latter part of the talk, we survey related work by various
authors including Alon, Conant, Fox, Pillay, Sanders, Sisask, Terry and Zhao,
further exploring this topic from both a combinatorial and a model-theoretic perspective.
</td>
</tr>
<tr>
<td align="center">15.30<br>-<br>16.00</td>
<td>Tea/Coffee</td>
<td>Common Room
</td>
</tr>
<tr>
<td align="center">16.00<br>-<br>17.00</td>
<td><b><a href="https://personalpages.manchester.ac.uk/staff/Marcus.Tressl/index.php">Marcus Tressl</a></b> (Manchester)</td>
<td><i>On closed ordered differential fields.</i>
<br>
<span style="font-family: monospace;">Abstract</span>:
An ordered differential field is an ordered field K together with a derivation d:K -> K; no interaction of d with the order is assumed.
Michael Singer has shown that the existentially closed ordered differential fields (denoted CODF) are axiomatisable with quantifier elimination in the language of ordered
differential rings. I will give an introduction to CODFs and report on some recent developments in the model theory of CODFs
and its generalizations.
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<br>

<hr>

<h3 align="center">Program of the 15<sup>th</sup> meeting on Tuesday, July 3<sup>rd</sup>, 2018 in Leeds</h3>

<div align="center">
<b>Venue</b>: <a href="http://ses.leeds.ac.uk/rooms#building=EC-Stoner-Building&room=http://ses.leeds.ac.uk/site/custom_scripts/ajax_loader.php?type=room&id=632055">EC Stoner SR (7.79)</a>,
in the
<a href="https://www.google.co.uk/maps/dir/Leeds+Station,+New+Station+St,+Leeds/Unnamed+Road,+Leeds+LS2+9DA/@53.8006738,-1.5581799,1598m/am=t/data=!3m2!1e3!4b1!4m14!4m13!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476705!2d53.7949483!1m5!1m1!1s0x48795c0280ecaf8b:0x578e6725dcd98d8a!2m2!1d-1.5515729!2d53.8055076!3e2">EC Stoner building,
Entrance 4 North</a>, University of Leeds, Leeds.

<a href="http://www.leeds.ac.uk/site/custom_scripts/campus_map.php">Campus Map</a>;
<!--<a href="https://www.google.co.uk/maps/dir/Leeds+station,+New+Station+Street,+Leeds+LS1+5DL,+United+Kingdom/53.8056952,-1.5544439/@53.800519,-1.5599437,15z/data=!3m1!4b1!4m9!4m8!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476008!2d53.7948289!1m0!3e2?hl=en">
Walking from Leeds railway station to MALL, School of Mathematics</a>-->
</div>
<br>
<table width="80%" border="1" align="center">
<tr>
<td align="center">10.30<br>-<br>11.00</td>
<td>Arrival and coffee will be in the Physics Research Deck.</td>
<td></td>
</tr>
<tr>
<td align="center">11.00<br>-<br>12.00</td>
<td><b><a href="https://cubides.users.lmno.cnrs.fr/">Pablo Cubides Kovacsics</a></b> (Caen)</td></td>
<td><i>On iso-definability of curves in Hrushovski-Loeser spaces</i>
<br>
<span style="font-family: monospace;">Abstract</span>: Hrushovski and Loeser introduced a model-theoretic version of the analytification of a quasi-projective variety over a non-archimedean valued field. Their construction gives rise to a strict pro-definable set in general and to an iso-definable set in the case of curves. In this talk I will report on a joint work with J&#233;rôme Poineau in which, focusing on the later case, we provide an alternative approach to endow the Hrushovsi-Loeser analytification of an algebraic curve with a definable structure. In particular, this allows us to get a complete description of the definable subsets of such curves.
</td>
</tr>
<tr>
<td align="center">12.00<br>-<br>13.00</td>
<td><b><a href="https://www.maths.ox.ac.uk/people/laura.capuano">Laura Capuano</a></b> (Oxford)</td>
<td><i>Unlikely intersections and o-minimality</i><br>
<span style="font-family: monospace;">Abstract</span>:  The theory of o-minimality has made a huge remark in arithmetic geometry in the study of the so called “problem of unlikely intersections”, starting with the alternative proof of Manin-Mumford conjecture due to Pila and Zannier. One of the main ingredients of the proof is a result of Pila about counting rational points of bounded height on subanalytic surfaces, which is a special case and predates the celebrated Pila-Wilkie theorem. Since then, there has been a lot of work centred around the Zilber-Pink conjecture, and Pila-Zannier “strategy” has been used to prove several results in this area in many different settings.
In my talk, I will give a general overview about these problems, with a special regard to questions of unlikely intersections inside tori and families of abelian varieties.
</td>
</tr>
<tr>
<td align="center">13.00<br>-<br>14.30</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td align="center">14.30<br>-<br>15.30</td>
<td><b><a href="http://home.mathematik.uni-freiburg.de/zghad/">Zaniar Ghadernezhad</a></b> (Imperial)</td>
<td><i>Minimality of automorphism groups of free homogeneous structures.</i><br>
<span style="font-family: monospace;">Abstract</span>: A topological group $G$ is called minimal if every bijective continuous homomorphism from $G$ to another Hausdorff topological group is a homeomorphism or equivalently, if $G$ does not admit a strictly coarser Hausdorff group topology; $G$ is called totally minimal if every continuous surjective homomorphism to a Hausdorff topological group is open. These minimality notions have been extensively studied in topological group theory and known for some cases for example the infinite permutation group and the unitary group. Automorphism groups of countable first order structures are topological groups and one could ask whether or not they are minimal.  In an interesting work Ben-Yaacov and Tsankov proved that automorphism groups of stable, $\omega$-categorical structures are totally minimal. In this talk we investigate the minimality of automorphism groups of free homogeneous structures. This is a joint work with Javier de la Nues González.
</td>
</tr>
<tr>
<td align="center">15.30<br>-<br>16.00</td>
<td>Tea/Coffee</td>
<td>
</td>
</tr>
<tr>
<td align="center">16.00<br>-<br>17.00</td>
<td><b><a href="https://www.maths.ox.ac.uk/people/philip.dittmann">Philip Dittmann</a></b> (Oxford)</td>
<td><i>Recovering Arithmetic from Galois Theory - a Model-Theoretic Perspective</i>
<br>
<span style="font-family: monospace;">Abstract</span>: A common task in field arithmetic is recovering information about a field, e.g. about its orderings and valuations, from Galois-theoretic data. Model-theoretic interpretability is one way to formalise such statements. I will present such an interpretation of Stone spaces of orderings and p-valuations in suitable Galois structures, applicable to wide classes of fields, for instance the class of all pseudo real closed and pseudo p-adically closed fields. An important part of this is finding a good model-theoretic language for Galois theory.
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<br>

<hr>


<h3 align="center">Program of the 14<sup>th</sup> meeting on December 9<sup>th</sup>, 2017 in Manchester</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>

<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="http://www-users.york.ac.uk/~varg1/">Victoria Gould</a></b> (York)</td>
<td><i>&aleph;<sub>0</sub>-categoricity for semigroups</i><br>
<span style="font-family: monospace;">Abstract</span>
may be found <a href="VictoriaGouldLYMOTSAbstract2017.pdf">here</a>.
</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="http://www.maths.manchester.ac.uk/~mprest/">Mike Prest</a></b> (Manchester)</td>
<td><i>Nori motives and model theory</i><br>
<span style="font-family: monospace;">Abstract</span>:
Homology and cohomology theories attach algebraic and numerical invariants to
varieties and schemes.  There are many such (co)homology theories and the idea
(of Grothendieck) is that there should be a universal such theory - one through
which all the others factor.  This would be an abelian category of &quot;motives&quot;
built from a suitable category of varieties.  In the 90s Nori gave a construction
of a category with some of the desired features.  A recent paper of Barbieri-Viale,
Caramello and Lafforgue gives a much more direct construction, using (topos-theoretic)
model theory.  Barbieri-Viale and I subsequently described an even more direct
approach using (classical-style) model theory.  In these approaches Nori
motives are imaginary sorts in an appropriate language.
I will talk about this and some current work with Luca Barbieri-Viale and Annette Huber.
</td>
</tr>

<tr>
<td align="center">13.00-14.30</td>
<td colspan="2"><b>Lunch</b></td>
</tr>

<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="http://www.math.univ-angers.fr/perso/darniere/home.html">Luck Darni&egrave;re</a></b> (Angers)</td>
<td><i>Lattices of closed semi-algebraic sets. </i><br>
<span style="font-family: monospace;">Abstract</span>:
Let K be a p-adically closed field, X a semi-algebraic set of
  dimension d defined over K and L(X) the lattice of semi-algebraic
  subsets of X which are closed in X. We prove that the complete
  theory of L(X) is decidable (contrary to what happens over a real
  closed field) and eliminates the quantifiers in a certain language
  Lasc, the Lasc-structure on L(X) being an extension by definition of
  the lattice structure. We classify these structures up to elementary
  equivalence, and get in particular that the complete theory of
  L(K^d) only depends on d, not on K nor even on p.
</td>
</tr>

<tr>
<td align="center">15.30-16.00</td>
<td colspan="2"><b>Coffee</b></td>
</tr>

<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://www1.maths.leeds.ac.uk/~pmtadb/">Andrew Brooke-Taylor</a></b> (Leeds)</td>
<td><i>Generalised model theory from a category theory perspective</i><br>
<span style="font-family: monospace;">Abstract</span>:
Shelah introduced the framework of Abstract Elementary Classes to generalise
model theory beyond the first order.  Parallel to this, in category theory
the notion of accessible categories was developed with a similar aim.
It has recently emerged that the two approaches are intimately related to each other.
In this talk I will give an overview of this connection,
with a particular eye to how set theory can contribute to the mix.
</td>
</tr>

<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: Frank Adams 1 in the
<a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>
<br>

<hr>

<h3 align="center">Program of the 13<sup>th</sup> meeting on October 21<sup>st</sup>, 2017 in Preston</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="">Sam Dean</a></b> (Glasgow)</td>
<td><i>Positive primitive formulas for sheaves</i><br>
<span style="font-family: monospace;">Abstract</span>:
Others have defined what it should mean for a sheaf to sit inside another sheaf as a pure substructure. This is done in an algebraic fashion. But in the model theory of modules, we know well that this condition can be said in terms of pp formulas. Sheaves, not usually being 1st-order structures, can't obviously be approached like this. Even when we do get a nice class of sheaves which are (secretly) 1st-order structures, the answer we get for what the usual notion of purity means is geometrically wrong. I will give a notion of a pp formula for sheaves which fits with the geometric notion of purity, and explain what the remaining questions are.


</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="http://www.maths.manchester.ac.uk/~avb/">Sasha Borovik</a></b> (Manchester)</td>
<td><i>Permutation groups of finite Morley rank</i><br>
<span style="font-family: monospace;">Abstract</span>:
I will introduce some basic concepts and ideas of this theory, and will survey latest results by
Altinel, Berkman, Borovik, Deloro, and Wiscons (in various combinations of authors).
</td>
</tr>
<tr>
<td align="center">13.00-14.30</td>
<td colspan="2"><b>Lunch</b></td>
</tr>
<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="http://www.lancaster.ac.uk/maths/about-us/people/gabor-elek">Gabor Elek</a></b> (Lancaster)</td>
<td><i> Limits of finite graphs via ultraproducts</i><br>
<span style="font-family: monospace;">Abstract</span>:
I will show how to obtain the Lovasz-Szegedy resp. Benjamini-Schramm graph limits of dense resp. sparse
graphs using ultraproducts and ultralimits.
</td>
</tr>
<tr>
<td align="center">15.30-16.00</td>
<td colspan="2"><b>Coffee</b></td>
</tr>
<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://personalpages.manchester.ac.uk/staff/Gareth.Jones-3/index.php">Gareth Jones</a></b> (Manchester)</td>
<td><i>Pfaffian functions and elliptic functions</i><br>
<span style="font-family: monospace;">Abstract</span>:
I will discuss work with Harry Schmidt in which we give a pfaffian definition of
Weierstrass elliptic functions, refining a result due to Macintyre.
The complexity of our definition is bounded by an effective absolute constant.
As an application we give an effective version of a result of Corvaja, Masser and
Zannier on a sharpening of Manin-Mumford for non-split extensions of elliptic curves by the additive group.
We also give a higher dimensional version of their result.
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: <a href="https://www.google.co.uk/maps/place/53%C2%B045'42.4%22N+2%C2%B042'31.2%22W/@53.7617862,-2.7108557,17z/data=!3m1!4b1!4m6!3m5!1s0x0:0x0!7e2!8m2!3d53.7617832!4d-2.7086672?hl=en&authuser=0">Foster Building</a>, lecture theatre 2, UCLAN.
The campus map can be found <a href="UCLANcampus_map.pdf">here</a>.
</center>

<br>

<hr>

<h3 align="center">Program of the 12<sup>th</sup> meeting on Tuesday, May 30<sup>th</sup>, 2017 in Manchester</h3>
<center>
Venue: Frank Adams 1 in the <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>
<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> Talk by <a href="https://www.wwu.de/Logik/en/hils/">Martin Hils</a>.<br>
Title: <i>Model theory of compact complex manifolds with an automorphism</i><br>
<span style="font-family: monospace;">Abstract</span>:
One may develop the model theory of compact complex manifolds (CCM) with a generic automorphism in rather close analogy to what has been done for existentially closed difference fields, in important work by Chatzidakis and Hrushovski, among others. The corresponding first order theory CCMA is supersimple, and the Zilber trichotomy holds for "finite-dimensional" types of SU-rank 1.
<br>
In the talk, I will present some results in CCMA in the spirit of geometric simplicity. Moreover, I will discuss the issue whether a given sort of CCM is stably embedded in CCMA. This is joint work with Martin Bays and Rahiim Moosa.
</td>
</tr>
<tr><td>12:00-13:00</td><td> Question proposal session</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-17:00</td><td> Question answer session and discussion</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td>
</tr>

</table>
<br>
<br>

<hr>


<h3 align="center">Program of the 11<sup>th</sup> meeting on Saturday, March 11<sup>th</sup>, 2017 in Leeds</h3>

<div align="center">
<b>Venue</b>: MALL 2, School of Mathematics, University of Leeds, Leeds.
<a href="http://www.leeds.ac.uk/site/custom_scripts/campus_map.php">Campus Map</a>;
<a href="https://www.google.co.uk/maps/dir/Leeds+station,+New+Station+Street,+Leeds+LS1+5DL,+United+Kingdom/53.8056952,-1.5544439/@53.800519,-1.5599437,15z/data=!3m1!4b1!4m9!4m8!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476008!2d53.7948289!1m0!3e2?hl=en">
Walking from Leeds railway station to MALL, School of Mathematics</a>
</div>
<br>
<table width="80%" border="1" align="center">
<tr>
<td align="center">10.30<br>-<br>11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00<br>-<br>12.00</td>
<td><b><a href="https://engineering.leeds.ac.uk/staff/810/Dr_Isolde_Adler">Isolde Adler</a></b>(Leeds)</td></td>
<td><i>Testing logically defined properties on structures of bounded degree</i>
<br>
<span style="font-family: monospace;">Abstract</span>:
Property testing (for a property P) asks for a given input, whether it has
property P, or is "far" from having that property. A "testing algorithm" is a
probabilistic algorithm that answers this question with high probability correctly,
by only looking at small parts of the input.
<br>
Testing algorithms are thought of as "extremely efficient",
making them relevant in the context of big data.
<br>
We extend the bounded degree model of property testing from graphs
to relational structures, and we discuss testability of first-order
logic and monadic second-order logic in this model.
<br>
This is joint work with Frederik Harwath.
</td>
</tr>
<tr>
<td align="center">12.00<br>-<br>13.00</td>
<td><b><a href="http://personalpages.manchester.ac.uk/staff/omar.sanchez/">Omar León Sánchez</a></b> (Manchester)</td>
<td><i>Conditions for finite-rank types to be isolated in omega-stable theories (and applications)</i><br>
<span style="font-family: monospace;">Abstract</span>:
In omega-stable theories, isolated types play a crucial role; for instance,
they are known to be dense in the (Stone) type space over any set of parameters.
It is thus important to understand characterizations of such types in terms of
more "algebraic" conditions. One potential condition is that of weak-orthogonality.
We will see that weak-orthogonality together with analisability (to a given
definable set) imply isolation. While this does not characterize isolated types,
it does yield interesting applications in the theory of differential
Hopf algebras and, more generally, Hopf-Ore extensions (these notions will be explained).
This is joint work with J. Bell and R. Moosa.
</td>
</tr>
<tr>
<td align="center">13.00<br>-<br>14.30</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td align="center">14.30<br>-<br>15.30</td>
<td><b><a href="">Thomas Quinn-Gregson</a></b> (York)</td>
<td><i>Homogeneity of Inverse Semigroups</i><br>
<span style="font-family: monospace;">Abstract</span>:
The concept of homogeneity of relational structures has connections to model theory, permutation groups and combinatorics. A number of complete classifications have been obtained, including those for graphs, semilattices and posets. We may extend this definition by naming an arbitrary structure homogeneous if every isomorphism between finitely generated sub-substructures extends to an automorphism. The key to this extension is that connections with model theoretic properties such as quantifier elimination and $\aleph_0$-categoricity remain.
<br>
 An inverse semigroup $S$ is a semigroup in which every element has a unique inverse, that is, if $a \in S$ then there exists a unique $b \in S$ such that $a = aba$ and $b = bab$, which we denote as $a^{-1}$. It is clear that groups are inverse semigroups, as indeed are semilattices with binary operation of meet. Since an inverse semigroup can be viewed as either a semigroup or as a unary semigroup (a semigroup equipped with a basic unary operation), we obtain two concepts of homogeneity; homogeneous semigroups and homogeneous inverse semigroups.
<br>
We discuss how the two concepts of homogeneity differ, and how the homogeneity of an inverse semigroup effects its substructure, in particular its semilattice of idempotents and maximal subgroups. We also consider the following question: Given a homogeneous group $G$, which homogeneous inverse semigroups contains $G$ as a maximal subgroup? This will be completely answered for the case where $G$ is finite and where $G$ is Hall's universal locally finite group.
</td>
</tr>
<tr>
<td align="center">15.30<br>-<br>16.00</td>
<td>Tea/Coffee</td>
<td>
</td>
</tr>
<tr>
<td align="center">16.00<br>-<br>17.00</td>
<td><b><a href="http://www.math.uni.wroc.pl/~dobrowol/">Jan Dobrowolski</a></b> (Leeds)</td>
<td><i>Polish structures</i>
<br>
<span style="font-family: monospace;">Abstract</span>:
The notion of a Polish structure is a purely topological concept
(it can be thought of as a Hausdorff topological space X equipped
with a continuous action of a Polish group G), which is, however,
inspired by model theory. After introducing the basic concepts and
explaining in what way some model-theoretic intuitions can be transferred
to this setting, I will discuss the main directions of research and open problems
related to that subject.
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<br>

<hr>

<h3 align="center">Program of the 10<sup>th</sup> meeting on December 10<sup>th</sup>, 2016 in Preston</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="http://docenti.unicam.it/pdett.aspx?ids=N&tv=d&UteId=612">Sonia L'Innocente</a></b> (Camerino)</td>
<td><i>Irreducible generalised power series</i><br>
Abstract:
A classical tool in the study of real closed fields are the fields K[[G]] of generalised
power series (i.e., formal sums with well-ordered support) with coefficients in a field K of
characteristic 0 and exponents in an ordered abelian group G.
A  fundamental result by Berarducci ensures the existence of irreducible series
in the subring of K[[G]] consisting of the generalised power series with non-positive
exponents. In this work, we are able to prove that all series in this subring can be
factorized as a product of irreducibles and a "small" series, first in the case
when the group is the additive group of real numbers and then,  in the case of arbitrary groups.
</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="http://www1.maths.leeds.ac.uk/pure/logic/homepages/daoud.html">Daoud Siniora</a></b> (Leeds)</td>
<td><i>Ample Generics and Fraisse limits</i><br>
Abstract: The automorphism group of a countably infinite first order structure becomes a
topological group when endowed with the pointwise convergence topology.
We then can ask whether the automorphism group has 'ample generics'? By the work of Hodges,
Hodkinson, Lascar, and Shelah, and later by Kechris and Rosendal, we can answer this question
in the setting of homogeneous structures, or Fraisse limits, by examining the age of the structure.
In this talk I will introduce ample generics, and an approach to show their existence for
homogeneous structures. Moreover, I will discuss some group theoretic consequences of the
existence of ample generics including the small index property, uncountable cofinality, and
the Bergman property.
</td>
</tr>
<tr>
<td align="center">13.00-14.30</td>
<td colspan="2"><b>Lunch</b></td>
</tr>
<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="">Davide Penazzi</a></b> (UCLan)</td>
<td><i>Topological dynamics in the p-adic world</i><br>
Abstract: I will provide a brief introduction on topological dynamics and model theoretic applications,
i.e. when the flow is that of a group G acting on its type space S_G(M).
I will then focus on the study of the case of SL_2(Q_p).
In a joint work with Pillay and Yao we determine its minimal flows,
the Ellis group and the universal minimal flow.
</td>
</tr>
<tr>
<td align="center">15.30-16.00</td>
<td colspan="2"><b>Coffee</b></td>
</tr>
<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://personalpages.manchester.ac.uk/staff/arno.fehm/">Arno Fehm</a></b> (Manchester)</td>
<td><i>Existentially definable henselian valuation rings with p-adic residue fields</i><br>
Abstract: Earlier joint work with Sylvy Anscombe gave us an abstract valuation theoretic
condition characterizing those fields F for which F[[t]] is existentially 0-definable in F((t)).
In this talk I will report on joint work with Sylvy Anscombe and Philip Dittmann in which the study
of this condition leads us to some beautiful results on the border of number theory and model theory.
In particular, I will present and apply a p-adic analogue of Lagrange's Four Squares Theorem.
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: Foster Building, lecture theatre 2, UCLAN.
Directions to the campus can be found <a href="https://maps.google.co.uk/maps?f=q&source=s_q&hl=en&geocode=&authuser=0&q=fylde+building+PR12HE&aq=&vps=1&jsv=467b&sll=53.726779,-2.858505&sspn=0.301026,0.727158&vpsrc=0&ie=UTF8&ct=clnk&cd=1&spell=1">here</a>.
The campus map can be found <a href="UCLANcampus_map.pdf">here</a>.
</center>

<br>
<hr>

<h3 align="center">Program of the 9<sup>th</sup> meeting on Wednesday, June 15<sup>th</sup>, 2016 in Leeds</h3>

<div align="center">
<b>Venue</b>: MALL, School of Mathematics, University of Leeds, Leeds.
<a href="http://www.leeds.ac.uk/site/custom_scripts/campus_map.php">Campus Map</a>;
<a href="https://www.google.co.uk/maps/dir/Leeds+station,+New+Station+Street,+Leeds+LS1+5DL,+United+Kingdom/53.8056952,-1.5544439/@53.800519,-1.5599437,15z/data=!3m1!4b1!4m9!4m8!1m5!1m1!1s0x48795c1efdf4eb25:0x8a34c051349bc998!2m2!1d-1.5476008!2d53.7948289!1m0!3e2?hl=en">
Walking from Leeds railway station to MALL, School of Mathematics</a>
</div>
<br>
<table width="80%" border="1" align="center">
<tr>
<td align="center">10.30<br>-<br>11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00<br>-<br>12.00</td>
<td><b><a href="http://matematicas.uniandes.edu.co/~dagarcia/?Op=EN">Dario Garcia</a></b> (Leeds)</td></td>
<td><i>Unimodularity unified</i>
<br>
Abstract: Unimodularity was defined by Hrushovski, in his proof that a unimodular strongly minimal set is locally modular, thus generalising Zilber’s result thata locally finite strongly minimal set is locally modular.



It was claimed in the same paper that unimodularity was equivalent to an a priori weaker notion known later as functional unimodularity. In an attempt to clarify the situation, Pillay and Kestner distinguished two types of functional unimodularity -one for definable sets and one for type-definable sets- and studied their relationship in the context of strongly minimal structures.
<br>
In this talk, I will present joint with Wagner where we introduce yet another variant called correspondence unimodularity (for types and for definable sets) and present several results describing the relationship between the different concepts.
<br>
For instance, we show the variants of unimodularity for types coincide in omega-stable theories, and all variants coincide for non-multidimensional theories where the dimension is associated to strongly minimal types (e.g. strongly minimal theories or groups of finite Morley rank).
</td>
</tr>
<tr>
<td align="center">12.00<br>-<br>13.00</td>
<td><b><a href="http://wwwmath.uni-muenster.de/u/franziska.jahnke/en/">Franziska Jahnke</a></b> (Münster)</td>
<td><i>Henselianity in the language of rings </i><br>
Abstract:  (Joint work with Sylvy Anscombe) We consider four properties of a field K related to the existence of (definable) henselian valuations on K and on elementarily equivalent fields and study the implications between them. Surprisingly, the full pictures look very different in equicharacteristic and mixed characteristic.
</td>
</tr>
<tr>
<td align="center">13.00<br>-<br>14.30</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td align="center">14.30<br>-<br>15.30</td>
<td><b><a href="">Erick Garcia Ramirez</a></b> (Leeds)</td>
<td><i>Tangent cones and stratifications in RCVF</i><br>
Abstract: I will talk about tangent cones of definable sets in real closed valued fields. A notion of 't-stratification' will be introduce too and I will then explain how a t-stratification of a definable set induces t-stratifications on tangent cones. I will also discuss further interests on this subject.
</td>
</tr>
<tr>
<td align="center">15.30<br>-<br>16.00</td>
<td>Tea/Coffee</td>
<td>
</td>
</tr>
<tr>
<td align="center">16.00<br>-<br>17.00</td>
<td><b><a href="http://www.dm.unipi.it/cluster-pages/fornasiero/">Antongiulio Fornasiero</a></b> (Parma)</td>
<td><i>Non-elementary lovely pairs</i>
<br>
Abstract:
We present Lovely Pairs: expansions of a structure M with a predicate P for a "small" set (satisfying certain additional properties).
Lovely pairs (a generalization of Poizat's "Belle paires") have been studied (in several contexts and under various names) for a long time.
The prototypical cases are the real field R with P denoting the real algebraic numbers, or the complex field C with  P a proper algebraically closed subfield.
In the classical cases, P has always been an elementary substructure of M (the "elementary" lovely pairs).
However, more recent works have considered other kind of structures that resemble lovely pairs, but where  P is not an elementary substructure (e.g.: P a dense transcendence basis of R, or P a transcendence basis of C, or P a dense multiplicative subgroup of R* of finite rank).
We will show that such "non-elementary" lovely pairs have much in common with the elementary ones.
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<br>

<br>
<hr>

<h3 align="center">Program of the 8<sup>th</sup> meeting on Saturday, March 12<sup>th</sup>, 2016 in Manchester</h3>
<center>
Venue: Frank Adams 1 in the <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>
<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
<td></td>
</tr>
<tr><td>11:00-12:00</td><td><a href="http://www.maths.manchester.ac.uk/people/staff/profile/?ea=fabrizio.barroero">Fabrizio Barroero</a> (Manchester)</td>
<td>
<b>Unlikely intersections in families of powers of elliptic curves</b><br>
<i>Abstract:</i>
Let E_t be the Legendre elliptic curve of equation Y^2=X(X-1)(X-t). In
2010 Masser and Zannier proved that, given two points on E_t with
coordinates algebraic over Q(t), there are at most finitely many
specializations of t such that the two points become simultaneously
torsion on the specialized elliptic curve, unless they were already
generically linearly dependent. One of the main ingredients of the proof
is a result of Pila about counting rational points of bounded height on
subanalytic surfaces, which is a special case and predates the
celebrated Pila-Wilkie theorem.
As a natural higher-dimensional analogue, we considered the case of n
generically independent points on E_t with coordinates algebraic over
Q(t). Then there are at most finitely many specializations of t such
that two independent relations hold between the specialized points. Here
one needs a more sophisticated counting theorem: relying on results of
Pila, we estimate the number of points on some subanalytic surfaces
lying on certain linear affine varieties defined by equations with
rational coefficients of bounded height.
This is joint work with L. Capuano.
</td>
</tr>
<tr><td>12:00-13:00</td><td><a href="">Davide Penazzi</a> (Preston)</td>
<td><b>Existence Theorems for Differential Equations</b><br>
<i>Abstract:</i>
We build on the article "Existence Theorems for Systems of Implicit Differential Equations" of Grill, Knebusch and Tressl; where it was shown that given a polynomial differential ideal of R{X_1,...X_n} which is semireal, then there exists an analytic map c from an interval I in R to R^N such that c solves the differential equations of the ideal (i.e. f(c(t))=0 for all f in the ideal and t in I). Our work aims at obtaining similar results for differential equations with initial value conditions (IVPs) and in a more general context: when R is the ring of convergent power series in one variable, i.e. for differential equations with power series coefficients.
I will outline the results we have obtained so far and some of the ideas behind them.
</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
<td></td>
</tr>
<tr><td>14:30-15:30</td><td><a href="https://math.osu.edu/people/herzog.23">Ivo Herzog</a> (Ohio State)</td>
<td><b>Universal *-regular rings</b><br>
<i>Abstract:</i>
Using the model theory of modules, we prove that if (R,i) is a ring with involution,
then there exists a morphism $u: (R,i) \to (R',i'),$ with R' a *-regular ring,
that is universal, in the sense that any such morphism factors in a unique way through u.
Recall that an involution i of a ring R is an anti-automorphism of order 2 and that a von Neumann
regular ring R with involution is called *-regular if for all r in R, $i(r)r \neq 0.$
For a commutative ring equipped with the identity involution,
the existence of a universal *-regular ring was proved by Olivier.
<br>&nbsp;&nbsp;
Suppose that L is a split semisimple Lie algebra over a field k of characteristic 0.
We will use a result from J.C. Jantzen's thesis together with a theorem of Harish-Chandra
to prove that the universal enveloping algebra U(L) may be equipped with an involution i in such a way that the morphism of
(U(L),i) into its universal *-regular ring is an embedding.
</td>
</tr>
<tr><td>15:30-16:00</td><td> Coffee</td>
<td></td>
</tr>
<tr><td>16:00-17:00</td><td><a href="http://poisson.phc.unipi.it/~mantova/">Vincenzo Mantova</a> (Leeds)</td>
<td><b>Towards a composition on surreal numbers</b><br>
<i>Abstract:</i>
In a recent work with Alessandro Berarducci, we have shown that surreal numbers
admit the structure of a field of transseries with a compatible "simplest" derivation.
This raises the question whether surreal numbers can also be interpreted as differentiable
functions, forming in fact a non-standard Hardy fields closed under composition.
I will present the early partial results on this problem, with both positive
and negative answers. This is joint work with Alessandro Berarducci.
</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td>
<td></td>
</tr>

</table>
<br>
<br>

<hr>

<h3 align="center">Program of the 7<sup>th</sup> meeting on December 5<sup>th</sup>, 2015 in Preston</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="http://www.dwolf.eu/">Daniel Wolf</a></b> (Leeds)</td>
<td><i>R-macs and Lie coordinatisation</i><br>
Abstract: I will present the notion of an R-mac, a generalisation of the definition
of an N-dimensional asymptotic class given by Elwes, Macpherson and Steinhorn in 2007.
I will then go over my current efforts to try to adapt the work of Cherlin and Hrushovski
on Lie Coordinatisation to the R-mac setting. Joint work with Sylvy Anscombe (UCLan),
Dugald Macpherson (Leeds) and Charles Steinhorn (Vassar)
</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="">Rosie Laking</a></b> (Manchester)</td>
<td><i>Pointed morphisms and the lattice of pp formulas</i>
</td>
</tr>
<tr>
<td align="center">13.00-14.30</td>
<td colspan="2"><b>Lunch</b></td>
</tr>
<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="">Edith Vargas-Garcia</a></b> (Leeds)</td>
<td><i>An introduction to the reconstruction of the topology on monoids of the rationals</i>
<a href="EdithAbstractLYMOTSNov2015.pdf">Abstract</a>
</td>
</tr>
<tr>
<td align="center">15.30-16.00</td>
<td colspan="2"><b>Coffee</b></td>
</tr>
<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://www.dm.unipi.it/~berardu/">Alessandro Berarducci</a></b> (Pisa)</td>
<td><i>Compact domination, o-minimal homotopy and Pillay's conjectures</i><br>
Abstract: I will report on work Hrushovski, Peterzil, Pillay and Simon on NIP theories and compact domination
and develop it further, yielding a new proof of Pillay's conjectures via an o-minimal "nerve theorem".
This is joint work with Alessandro Achille
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: Foster Building, lecture theatre 2, UCLAN.
Directions to the campus can be found <a href="https://maps.google.co.uk/maps?f=q&source=s_q&hl=en&geocode=&authuser=0&q=fylde+building+PR12HE&aq=&vps=1&jsv=467b&sll=53.726779,-2.858505&sspn=0.301026,0.727158&vpsrc=0&ie=UTF8&ct=clnk&cd=1&spell=1">here</a>.
The campus map can be found <a href="UCLANcampus_map.pdf">here</a>.
</center>

<br>
<hr>

<h3 align="center">Program of the 6<sup>th</sup> meeting on Friday, June 26<sup>th</sup>, 2015 in Manchester</h3>
<center>
Venue: Frank Adams 1 in the <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, The University of Manchester.
</center>
<br>
<table width="80%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> Talk by <a href="http://math.univ-lyon1.fr/~pizarro/index.html">Amador Martin-Pizarro</a>.<br>
Title: <i>Definable and interpretable groups in pairs of algebraically closed fields</i>.<br>
Abstract: We will provide a characterisation of definable groups in a beautiful pair (K, E) of algebraically closed fields: every definable group projects, up to isogeny, onto the subgroup of E-rational points of some algebraic group defined over E with kernel an algebraic group. If time permits, we will discuss the characterisation of interpretable groups.</td>
</tr>
<tr><td>12:00-13:00</td><td> Question proposal session</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-17:00</td><td> Question answer session and discussion</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td>
</tr>

</table>
<br>
<br>
<hr>
<br>
<h3 align="center">Program of the 5<sup>th</sup> meeting on Tuesday, January 13<sup>th</sup>, 2015 in Leeds</h3>

<div align="justified"><b>Venue</b>: Roger Stevens Lecture Theatre 16 -- the Roger Stevens lecture theatre block (adjacent to the School of Mathematics), is building 89 on
the <a href="http://www.leeds.ac.uk/site/custom_scripts/campus_map.php">Campus Map</a>.
Please note that the School of Mathematics is currently being refurbished. We propose meeting initially for coffee at 10.30 in the Cafe above the School of Mathematics (building 84a on the campus map), which is  linked to the Roger Stevens building by an overhead walkway and remains open.
</div>
<br>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30<br>-<br>11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00<br>-<br>12.00</td>
<td><b><a href="http://www.maths.leeds.ac.uk/index.php?id=263&uid=1045">Dugald Macpherson</a></b> (Leeds)</td></td>
<td><i>Pseudofinite dimension and pseudofinite structures</i>
<br>
Abstract: I will discuss recent joint work with Garcia and Steinhorn on a notion of pseudofinite dimension for definable sets in pseudofinite structures, introduced by Hrushovski and Wagner and developed further by Hrushovski. In particular, I will discuss conditions on pseudofinite dimension which ensure that a structure is simple, or supersimple, or stable, or that forking can be characterised by dimension-drop. I will discuss examples, and some possible applications.
</td>
</tr>
<tr>
<td align="center">12.00<br>-<br>13.00</td>
<td><b><a href="">Lovkush Agarwal</a></b> (Leeds)</td>
<td><i>The 11 Reducts of the Generic Digraph</i><br>
Abstract: Given two structures M and N, we say that N is a reduct of M if, intuitively speaking,
N is a less detailed version of M or if N is obtained from M by discarding information.
In this talk, I will describe what the reducts of the generic digraph are and time permitting will describe some aspects of the proof.
</td>
</tr>
<tr>
<td align="center">13.00<br>-<br>14.30</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td align="center">14.30<br>-<br>15.30</td>
<td><b><a href="http://personalpages.manchester.ac.uk/staff/Lorna.A.Gregory/index.php">Lorna Gregory</a></b> (Manchester)</td>
<td><i>Interpretation functors, wild algebras and undecidability</i><br>
Abstract: In this talk I will present results about uniform interpretations between module categories over finite dimensional algebras. In particular, I will focus on  attempts to prove a conjecture of Prest which says that if a finite-dimensional $k$-algebra is of wild representation type, a notion coming from representation theory, then it uniformly interprets $ Mod-k\langle x,y\rangle$  and  hence has undecidable theory of modules.
</td>
</tr>
<tr>
<td align="center">15.30<br>-<br>16.00</td>
<td>Tea/Coffee</td>
<td>
</td>
</tr>
<tr>
<td align="center">16.00<br>-<br>17.00</td>
<td><b><a href="">Charlotte Kestner</a></b> (UCLan)</td>
<td><i>Some model theory of bilinear forms</i>
<br>
Abstract:
 I will give a short introduction to geometric stability theory and independence relations, focussing on the tree properties. I will then introduce one of the main examples for general measureable structures, the two sorted structure of a vector space over a field with a bilinear form. I will state some results for this structure, and give some open questions.
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>

<br>
<br>
<hr>
<br>

<h3 align="center">Program of the 3<sup>rd</sup> meeting on Wednesday, June 18<sup>th</sup>, 2014 in Manchester</h3>

<br>
<center>
The format of the day was a bit different than usually.
</center>
<br>
<table width="50%" border="1" align="center">
<tr><td>10:30-11:00</td><td>Arrival and Coffee </td>
</tr>
<tr><td>11:00-12:00</td><td> Talk by <a href="http://www.normalesup.org/~simon/">Pierre Simon</a></td>
</tr>
<tr><td>12:00-13:00</td><td> Question proposal session</td>
</tr>
<tr><td>13:00-14:30</td><td> Lunch</td>
</tr>
<tr><td>14:30-17:00</td><td> Question answer session and discussion</td>
</tr>
<tr><td>17:00-</td><td> Pub and dinner</td>
</tr>

</table>
<!--<div align="left">
The format of the LYMOTS seminar day will be a bit different this time. The timetable is as follows:<br>
10:30-11:00 Arrival and Coffee <br>
11:00-12:00 Talk by <a href="http://www.normalesup.org/~simon/">Pierre Simon</a> <br>
12:00-13:00 Question proposal session<br>
13:00-14:30 Lunch<br>
14:30-17:00 Question answer session and discussion<br>
17:00 Pub and dinner<br>
</div>
-->
<br>
<center>
Venue: <a href="http://www.mims.manchester.ac.uk/info/directions.html">Alan Turing building</a>, University of Manchester.
</center>

<br>
<hr>

<h3 align="center">Program of the 2<sup>nd</sup> meeting on March 29<sup>th</sup>, 2014 in Leeds</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="http://www.maths.manchester.ac.uk/~mprest/">Mike Prest</a></b> (Manchester)</td></td>
<td><i>TBA</i></td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="http://immi.karimmi.de/">Immanuel Halupczok</a></b> (Leeds)</td>
<td><i>Families of definable sets in the ordered group $\mathbb{Z}$</i> <a href="http://anscombe.sdf.org/abstracts/lymots/lymots.html">Abstract</a>
</td>
</tr>
<tr>
<td align="center">13.00-14.30</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td align="center">14.30-15.30</td>
<td><b><a href="http://www.ronnienagloo.webspace.virginmedia.com/">Ronnie Nagloo</a></b> (Leeds)</td>
<td><i>On Transformations in the Painlev&eacute; family</i> <a href="http://anscombe.sdf.org/abstracts/lymots/lymots.html">Abstract</a>
</td>
</tr>
<tr>
<td align="center">15.30-16.00</td>
<td>Coffee</td>
<td>
</td>
</tr>
</tr>
<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://www.maths.qmul.ac.uk/~ivan/">Ivan Toma&#353;i&cacute;</a></b> (Queen Mary)</td>
<td><i>Applications of the twisted theorem of Chebotarev</i> <a href="http://anscombe.sdf.org/abstracts/lymots/lymots.html">Abstract</a>
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>

<center>
<b>Venue</b>: MALL, School of Mathematics, University of Leeds, Leeds.
Directions to the school can be found <a href="http://goo.gl/maps/7mGPV">here</a>.
The campus map can be found <a href="http://www.leeds.ac.uk/site/custom_scripts/campus_map.php">here</a>.
</center>

<br>
<hr>
<br>


<h3 align="center">Program of the 1<sup>st</sup> meeting on December 7<sup>th</sup>, 2013 in Preston</h3>
<table width="90%" border="1" align="center">
<tr>
<td align="center">10.30-11.00</td>
<td>Arrival and coffee</td>
<td></td>
</tr>
<tr>
<td align="center">11.00-12.00</td>
<td><b><a href="">Charlotte Kestner</a></b> (Preston)</td>
<td>NIP categories</td>
</tr>
<tr>
<td align="center">12.00-13.00</td>
<td><b><a href="http://personalpages.manchester.ac.uk/staff/Marcus.Tressl/index.php">Marcus Tressl</a></b> (Manchester)</td>
<td>Externally definable sets in real closed fields
</td>
</tr>
<tr>
<td align="center">13.00-15.00</td>
<td>Lunch</td>
<td></td>
</tr>
<tr>
<td align="center">15.00-16.00</td>
<td><b><a href="http://ptmat.fc.ul.pt/~tservi/">Tamara Servi</a></b> (Lisbon)</td>
<td>Quantifier elimination for generalised quasianalytic classes.
<a href="Abstract.Servi.LYMoTS2013.html">Abstract</a>
</td>
</tr>
<tr>
<td align="center">16.00-17.00</td>
<td><b><a href="http://www1.maths.leeds.ac.uk/pure/logic/homepages/andres.html">Andres Aranda-Lopez</a></b> (Leeds)</td>
<td>Supersimple homogeneous 3-graphs
</td>
</tr>
<tr>
<td align="center">17.00-</td>
<td>Pub and Dinner</td>
<td></td>
</tr>
</table>
<br>
<center>
Venue: Foster Building, lecture theatre 2, UCLAN.
Directions to the campus can be found <a href="https://maps.google.co.uk/maps?f=q&source=s_q&hl=en&geocode=&authuser=0&q=fylde+building+PR12HE&aq=&vps=1&jsv=467b&sll=53.726779,-2.858505&sspn=0.301026,0.727158&vpsrc=0&ie=UTF8&ct=clnk&cd=1&spell=1">here</a>.
The campus map can be found <a href="UCLANcampus_map.pdf">here</a>.
</center>

<br><br>

<h3 align="center"><a href="LeedsManchester.php">Manchester-Leeds meetings</a></h3>


<br>


<hr>
<h3 align="center">Links</h3>
<center>
<a href="https://sites.google.com/view/lornagregory/seemod">South and East of England Model Theory Network</a>
<br>
<a href="https://motuknetwork.github.io/">Model Theory in the UK</a>
<br>
<a href="http://modnet.imj-prg.fr/Home/">MODNET</a>
<br>
<a href="https://logic.leeds.ac.uk/events/">Logic Seminar Leeds</a>
<br>
<a href="https://events.manchester.ac.uk/calendar/tag:ser-se-maths-logic/">Logic Seminar Manchester</a>
</center>

<!--<?php echo html_check_links;?>-->
<hr>
<?php echo html_last_modified;?>
</body></html>

