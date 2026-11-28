<?php
function faqs(){
echo prehead().'<TITLE>RAAG FAQs</TITLE>'.head().'
<h3 align="center">Additional information and Frequently Asked Questions</h3>

<p align="justify">
  The RAAG Preprint Server helps to inform the mathematical public about recent
  research results in the area of Real Algebraic and Analytic Geometry. Authors
  can post their latest preprints on the server, which gives them an opportunity
  to announce their results informally and as early as possible, even if they
  are in preliminary form. Entries are not reviewed and can be updated as often
  as the authors wish. AUTHORS ARE EXPLICITLY ENCOURAGED TO SEND REVISIONS whenever
  this becomes necessary or seems desirable. </p>

<p align="justify">
The server accepts papers in the areas of
<ul>
  <li>Complexity theory and real computation</li>
  <li> Nash functions</li>
  <li>semi-algebraic geometry</li>
  <li> o-minimal structures and its variants</li>
  <li>Model theory of ordered structures </li>
  <li>Hardy fields and Transseries fields </li>
  <li> ordered algebraic structures and rings of continuous functions </li>
  <li> quadratic form theory related to RAAG</li>
  <li> real algebra, positivity and sums of squares</li>
  <li>noncommutative real algebra  </li>
  <li> real algebraic geometry</li>
  <li> real analytic and subanalytic geometry</li>
  <li> topology of real algebraic varieties</li>
</ul>
</p>
<p align="center">The <strong>MAILING LIST</strong>
  (<a href="'.host.my_filename.'?section=mailinglist" target="_top">'.host.my_filename.'?section=mailinglist</a>)
</p>
<p align="justify">
  To inform the RAAG community about new preprints, the server provides a mailing
  list that notifies subscribers by email about new preprints and revised versions
  of items already on the server.
  NOTE: The mailing list is NOT a forum for discussion, subscribers will not be
  swamped by a lot of messages. Experience shows that about two messages are sent
  every month, of course depending on the number of submissions.</p>
<p align="center"> <strong>WHAT HAPPENS AFTER A PAPER HAS BEEN SUBMITTED OR UPDATED?</strong></p>
<ol>
  <li> Usually the paper is displayed/updated on the preprint server within two
    days after submission. The server displays the
    dvi, postscript and pdf versions of the preprint, depending on what the author
    sends. If a tex-file was sent, then this tex-file itself will NOT be shown
    on the server.</li>
  <li> All authors of the paper will be informed that their work is available
    on the server or has been updated.</li>
  <li> The subscribers of the mailing list are informed about the new preprint
    or the revised version.</li>
</ol>
<p align="center"> <strong>HOW TO USE THE SERVER FOR A PARTICULAR PAPER? </strong></p>
<p align="justify">
  Each paper is displayed on the server with an ordinal number that is determined
  by the order of the INITIAL submission. This number NEVER changes, even if a paper
  is revised or withdrawn. The link of a preprint can be sent to other people,
  and it will always give them the most up to date information about the paper.
  For example, the link
  <a href="'.host.'preprints/0015.html" target="_top">'.host.'preprints/0015.html</a>
  always points to the preprint that was submitted as no 15. If the author should
  withdraw the paper entirely then the link will lead to a message that the paper
  has been withdrawn. If the author wishes, this message does not give any information
  about the identity of the paper. <br>
  The <strong>web address of a particular paper</strong> can be determined by clicking on the title of the paper on
  the <a href="'.host.'" target="_blank">Server\'s homepage</a>.
  Then the address is shown in the address bar of the web browser.</p>
<p align="center"> <strong>HOW TO WITHDRAW A PAPER? </strong></p>
<p align="justify">
  If they wish, authors can remove papers from the server. The papers can be replaced
  by a reference to a publication, or they can be withdrawn entirely. To withdraw a paper,
  send an e-mail to '.email(my_email).'
<NOSCRIPT>
    <em>Marcus Tressl. Email address protected by JavaScript. Please enable JavaScript to contact.</em>
</NOSCRIPT>.
</p>

<p align="center"> <strong>SUGGESTIONS AND COMMENTS</strong> </p>
  All users of the preprint server are urged to help improve this service by sending
  suggestions and comments to
<p align="center"> '.email(my_email).'
<NOSCRIPT>
    <em>Marcus Tressl. Email address protected by JavaScript. Please enable JavaScript to contact.</em>
</NOSCRIPT>
</p>
'. bottom();
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function related(){
echo prehead().'<TITLE>RAAG related topics</TITLE>'.head().'
<h3 align="center">Related manuscripts:</h3>
<P align="center">
<!--<div align="center"><A HREF="http://www.im.uj.edu.pl/preprint" target="_blank">IMUJ
    Preprints (Krakow).</A> </div>-->

  <!--<div align="center"><A HREF="http://ochoa.mat.ucm.es/~jesusr/workshop.html" target="_blank">Workshop
    on Real Geometry, Madrid, Dec. 2001.</A> </div>-->

  <!--<div align="center"><A HREF="http://www.maths.univ-rennes1.fr/~raag01/" target="_blank">RAAG
    meeting, Rennes, June 2001.</A> </div>-->
<div align="center"><A HREF="http://www.logique.jussieu.fr/modnet/Publications/Preprint server/" target="_blank">Model theory preprint server.</A> </div>
<div align="center"><A HREF="http://www.math.vanderbilt.edu/oal/" target="_blank">Order in Algebra and Logic.</A> </div>

  <div align="center"><A HREF="http://math.usask.ca/fvk/Valth.html" target="_blank">The Valuation Theory Home Page.</A> </div>
	<!--<A HREF="http://home.imf.au.dk/esn/" target="_blank">The European Singularities
    Network.</A>-->
    <!--<A HREF="http://www.mpim-bonn.mpg.de/html/preprints/preprints.html" target="_blank">Max-Planck-Institut für Mathematik Bonn - Preprints.</A>-->
    <br>

<h3 align="center">Search engines for mathematical preprints:</h3>

<p align="center">
  <A HREF="http://arxiv.org/archive/math" target="_blank">ArXiv Mathematics.</A>
  <A HREF="http://arxiv.org/find/math" target="_blank">Search ArXiv Mathematics.</A>
  <br>

  <A HREF="http://www.math.fsu.edu/Virtual/" target="_blank">WWW
  Virtual Library for Mathematics - Preprints. <br>
  </A><A HREF="http://www.ams.org/global-preprints/" target="_blank">AMS Directory
  of Mathematics Preprint and e-Print Servers. <br>
  </A> <A HREF="http://mathnet.preprints.org/" target="_blank">MPRESS: The Mathematics
  Preprint Search System. <br>
  </A> <A HREF="http://www.maths.usyd.edu.au:8000/MathSearch.html" target="_blank">MathSearch.</A>
</p>
<br>
'. bottom();
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function mailinglist(){
echo prehead().'<TITLE>RAAG Mailing List</TITLE>'.head().'
<center><h3>Mailing List:</h3></center>
By subscribing to our mailing list you will be informed if there are new preprints
or revised versions of preprints.
You can subscribe to the mailing list by sending email to
<!--<A HREF="&#109;&#97;&#105;&#108;&#116;&#111;&#58;maiser&#64;listserv.uni-regensburg.de?body=subscribe raag.preprint">-->
'.email(my_email.'?subject=subscribe raag.preprint').' with subject
<P>
<CENTER><B>subscribe raag.preprint</B></CENTER>
<P>
You can unsubscribe by sending email to
'.email(my_email.'?subject=unsubscribe raag.preprint').' with subject
<P>
<CENTER><B>unsubscribe raag.preprint</B></CENTER>
<P>
'. bottom();
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function authors(){
echo prehead().'<TITLE>RAAG Instructions for authors</TITLE>'.head().'
<center><h3>Instructions for authors (click <A HREF="'.my_filename.'?section=update">here</A>
if you want to update an article):</h3></center>

Articles for this server can be submitted by email to
'.email(my_email).'
<NOSCRIPT>
    <em>Marcus Tressl (email address protected by JavaScript. Please enable JavaScript to contact)</em>
</NOSCRIPT>
preferably as a TeX file
(any dialect, like Plain, LaTeX, AmSTeX; graphics should be included
as eps files).
The server will offer dvi, postscript and pdf versions only, not the
TeX source.

It is suggested that an abstract is provided containing informations
organized as follows:
<br><br>
Author:<br>
Title:<br>
Email:<br>
Mathematics Subject Classification 2000:
<A HREF="http://www.ams.org/msc/" target="_blank">MSC 2000</a>
(<A HREF="'.dir_include.'MSC2000.pdf" target="_blank">pdf-file</a>)<br>
Keywords and Phrases:<br>
Abstract Text: (5-10 lines, please try to avoid TeX commands,
   as this will be displayed in html)<br>



<br>
Upon request of the author, articles can be withdrawn from this
server, for example, if they are published and this is required by
copyright conditions. They may then be replaced by a reference to their
publication.
<br><br>
The subscribers of our
<A HREF="'.my_filename.'?section=mailinglist">mailing list</A>
will be informed about new articles.
<p>
'. bottom();
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
function update(){
echo prehead().'<TITLE>RAAG Updating items</TITLE>'.head().'

<center><h3>Instructions for updating articles:</h3></center>

Revisions of preprints can be submitted to the server by email to
'.email(my_email).'
<NOSCRIPT>
    <em>Marcus Tressl (email address protected by JavaScript. Please enable JavaScript to contact)</em>
</NOSCRIPT>
preferably as a TeX file (any dialect, like Plain, LaTeX, AmSTeX; graphics should be included
as eps files). The server will offer dvi, postscript and pdf versions only, not the
TeX source.
<br><br>

If the title, the abstract, the MSC, the e-mail or the authors have changed,
please include the new information in the e-mail
(click <A HREF="'.my_filename.'?section=authors">here</A> to see how these informations should be organized).
Otherwise, the old information will be used.
<br><br>

The revised version of the preprint will replace the
old one and will not go to the top of the list.
<br><br>

The subscribers of our
<A HREF="'.my_filename.'?section=mailinglist">mailing list</A>
will be informed about the new version.
<p>
'. bottom();
}//-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
?>
