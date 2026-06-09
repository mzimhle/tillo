# Solution Notes & Justifications

Please use this file to document your approach, decisions, and justifications for the tasks you've completed. This helps us understand your thought process and the reasoning behind your implementation choices.

Tools:

- VS Code
- Git Bash
- Microsoft Windows 11 Business OS
- PHP 8.5.1

The Setup:

- Root path: 
    - `/c/work/private/tillo`
- Added the .env file
    - RUN: `cp .env.example .env`
- Ran Docker to see if there would be any errors to fix, a view came up. 
    - RUN: `docker-compose up`
    - Fixed below:
        - Update the mailpit image for my docker
            - RUN: `docker pull axllent/mailpit:latest`
        - Stopped my computer's MySQL service as it conflicted with the current port assigned for the project's mysql database.
        - Added env_file (.env) on all the docker-compose.yml services:
           - ADDED: `env_file: - ./.env` on all services
           - ADDED: `WWWUSER` and `WWWGROUP` values.
    - Docker ran successfully afterwards - However URL: http://localhost/ was having issues
-   Continued with the instructions:
    -   Issues with running the sail package
    -   I was getting the error: `Docker or Podman is not running`
        -   RUN: `wsl --install`
        -   On docker
            -   Docker - `Resources -> WSL integration -> Enable integration with default WSL distro` is enabled.
            -   Docker - `Resources -> WSL integration -> Ubuntu` is enabled.
            -   Restart PC.
            -   RUN: `docker-compose up`
    -   RUN: `> wsl` to enable ubuntu command line.
    -   RUN: `> ./vendor/bin/sail up -d`
    -   RUN: `> ./vendor/bin/sail composer run dev`
-   Application ran successfully

## Task 1: Performance Investigation

-   In the ProductController::index() method, Changed the query to not se "::with('review')" static method. 
    ```php
    $query = Product::join('categories', 'products.category_id', '=', 'categories.id')
        ->leftJoin('reviews', 'products.id', '=', 'reviews.product_id')
        ->select(['products.*', 'categories.name as category_name'])
        ->selectRaw('ifnull(count(reviews.id), 0) as reviews_count, ifnull(round(avg(reviews.rating),1),0) as rating')
        ->groupBy('products.id');
    ```
    -   This was because:
        -   The `::with` static method would run the following queries separately
            -   `select * from products` query with reviews counted subquery
            -   `select * from reviews where product_id in(....)`
            -   `select * from categories where id = :id` - for each and every product
    -   So instead of the above, I put everything in one query for it to run once.
    -   I even considered using `laravel-doctrine/orm` because I'm not a fan of writing SQL queries in an MVC framework based application, decided not to just to use what is given as it may be what is used in the company.
-   Created an enum class for category colours.
    -   `\App\Enum\CategoryColor` so that I can call it after fetching the products above based on category name.

-   The application was still running around 8 seconds after the above fixes.
    -   Decided to add caching on the code, I used the default database caching
        -   It ran smoothly for about 3 seconds (my goal is to make it less than 2 seconds - industry standard.)
        -   After further investigation, redis was the best option especially for laravel applications.
        -   I was able to set it up, but my key were not being saved properly
            -   redis was saving `tillomart_database_tillomart_cache_|id_asc` as keys, after running `select 1` and `KEYS *` on its image, while the application was looking for `|id_asc`.
            -   Noticed that the time of the application was 2 hours behind
                -   Changed `config/app.php` this `'timezone' => 'UTC'` to `'timezone' => env('APP_TIMEZONE', 'Africa/Johannesburg'),`. - I am adding expiry time to cached info, so the current time is important
-   I then checked with memcache but I was unable to set it up properly - I then reverted back to the original database caching method.
    -   Time was cut from between 10 and 20 seconds to below 5 seconds, I understand the website is suppose to be less than 2 seconds though.

## Task 2: Email Reliability

On failure of the email being sent, we should have a second attempt to send out emails with a different mailer package like sendGrid, this will ensure that when the local mail server fails, we can use a separate one where we will need to pay of-coarse , but at least only on failure.

I would choose a paid version because at least, if set up correctly, the emails will be sent out, when local server fails.

I was going to add my own sendGrid account as an example, but ufortunately I had not paid it in a long time, since I do not use it as much anymore.

---

## Task 3: Order History Page

-   Display orders in a clean, organized list format
    -   Displayed successfully
-   Show key order information (order number, date, total, status)
    -   Displayed successfully
    -   Formatted the date and the currency
    -   Made the currency to show pounds as per the other pages.
-   Use the same theme and layout as the rest of the site (header, footer, styling)
    -   Used the same page format as the others.
    -   Added my own styling for the table on the list of orders
    -   The order details after clicking on them was copied from order confirmation page but changed here and there by removing some buttons and rearranging the top part. 
-   Be accessible only to authenticated users
    -   Added the links under the middleware for auth
    -   When hardcoding those links, the user is redirected to the login page.
-   Allow users to click on an order to view more details (optional enhancement)
    -   Used the OrderConfirmation template to create my own and renamed it HistoryOrder
    -   Made a few changes on the buttons, but everything else stayed the same   
BONUS: Include pagination for 10+ orders
-   This was also done, pagination is set at 10

## General Notes

Non for this section. General decisions and notes are included on other sections of this page.

### Technical Decisions

-   CACHING - I investigated database, redis and memcache - I could not unfortunately setup memcache
    -   I created a separate image for it which ran but was not connecting to the laravel site.
    -   Online the best to use was redis, but from what I had seen, database caching was working well for this site, hence I used it, instead. The speed came at below 3 seconds while redis was at 6 seconds
-   In terms of architecture and design, I did not want to change must because I wanted to leave the site as is and use its current design for the sake of the assessment.
-   Most of my other technical decisions are recorded on the first topic of this README.
-   Another notable change is that I created an enum for the categories since they do not have their own table in the database.
-   Because I was using a windows machine with git bash, the linux commands were not working, so I had to install wsl which I then had to also connect it with my docker laravel image to run them - explained on my configuration.

### Testing Approach

-   This was honestly not a big website so simple testing was done, used firebug and sail log to check for issues.

### Future Considerations

-   I would definitely investigate more memory caching then the current choice I made, because I believe it would be faster
-   I am not a fan of how I did the database queries, as mentioned before using doctrine would have helped, the way it currently works to make joins it makes separate queries which slows down the application then joins them as an array later, however doctrine manages those relationships a lot better with only one query. I would definitely change that.
-   Besides caching, non that i can think of because 
    -   The email issue is that I would have a sendgrid backup which uses another company to send out emails should ours fail - which SHOULD not ever stop working, 
    -   The last tasks was to just show your history of orders after logging in which was relatively straight forward.
-   Paths to logs is using to "Cworkprivatetillostoragelogs", which is a folder created on the application's root path, I did not have time to investigate this, but also it was not a train smash. Its a matter of changing paths to be correct for my windows machine.
---

## Questions or Clarifications

-   No questions, they were pretty straight forward, the setup however is not a one size fits all, but then again, that may be the whole point of an assessment, to run it on whatever platform/OS you are comfortable in, so even that one is not an issue.
