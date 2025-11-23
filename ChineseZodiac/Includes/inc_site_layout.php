<!-- inc_site_layout.php -->
<div class="php-info main-content">
    <h1>Site Layout</h1>
    <h2>Web Templates</h2>
    <p>Web templates are great options to save time in building your web site.
        They allow you to reuse code in static areas of your site, such as
        the header and footer, rather than having to rewrite the same code 
        for individual pages. Web templates also can accomodate dynamic areas
        of your site. 
    </p>

    <h2>Static VS Dynamic Content</h2>
    <p>A web template contains the html, head, and body tags of your
        site. In the body, you can use include or require statements
        to add your include files for the static and dynamic portions
        of your site.
    </p>
    <p>Static content is content that rarely changes, as mentioned above. Dynamic 
        content changes in response to user input. PHP uses include or require 
        statements to show the content on your site. For static content, the include 
        or require statement alone is enough to show what you need. Dynamic content 
        is displayed differently. One way is to use a case statement. The case 
        statement uses the isset() function to check if there is a page query parameter 
        set in the URL. If it is, the case that matches the parameter runs an 
        include or require statement to display the correct content.
    </p>  
</div>