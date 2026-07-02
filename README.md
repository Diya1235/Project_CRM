## PROJECT_CRM
Project CRM is a laravel application(backend) that defines or showcase a small slice of the actual CRM model. It was created as an assignment 
task to better understand the concepts of how a manager handles the leads,assigns to rep(employee/salesperson),how a rep then add
activities to it and all.

## Features 
- User Authentication and authorization  by Sanctum API
- Manager creating leads,assigning to rep
- Manager viewing reports and dashboards
- Rep able to see his assigned leads and change status
- Use of Eager loading(with()) to prevent N+1 problem in sql queries
- A lead cannot be directly said won/lost without any activity registered.
- Request Classes for validation
- Resources for Json data handling
- Policy for authorizing instead of using middleware
  

## Tech Stack
Larvel 12, PHP 8.2, Mysql for database.
Sanctum API for authentication

## Installation

1. Laravel(through composer)
2. creating project (laravel new project_crm)
3. sanctum api installation

## Application flow (w.r.t Backend)
                                                 
   (Manager)                                           (Rep)
 Manager logs in                                    Rep logs in
      |                                                  |
 Creates a lead                                    Views the lead assigned to him
      |                                                   |
 Assigns a rep to lead                             Add activities,change status
      |                                                   |
 Sees the dashboard and reports                    Cannot directly change status to won/lost
      |                                                   |
  Logout                                             Logout



## Routes
1. /api/login : Login route
 -body: email:"manager@test.com"
        password:"manager"

2. /api/logout : Logout route
   -header: Authorization : Bearer token

3. Leads all operations:
   
  * GET - /api/leads : list all leads
    -header : Authorization : Bearer token
           Content-type: application/json
    # Filtering
    -> /api/leads?status=new (filters leads with status)
    -> /api/leads?source=website  
    -> /api/leads?assigned_to=5
    ->  /api/leads?search=john
    -> /api/leads?page=2&per_page=10

    
  * POST - /api/leads : Create a lead(can be done by manager only)
     -header: Authorization : Bearer token
           Content-type: application/json
     -body: name,email,phone,company,source,status,expected_value,assigned_to

  * GET - /api/leads/{id} : view the lead information with that id
     -header: Authorization : Bearer token
           Content-type: application/json
  
  * PATCH - /api/leads/{id} : updating lead fields with status (by manager or rep)
     -header: Authorization : Bearer token
           Content-type: application/json
     - body: lead fields
  
  * POST - /api/leads/{id}/assign : assigns user_id to a lead/updates assigned_to id of lead(only by manager)
    -header: Authorization : Bearer token
           Content-type: application/json
    - body : assigned_to
  
  * POST -/api/leads/{id}/activities : add activities
      -header: Authorization : Bearer token
           Content-type: application/json
       body : type,body,occured_at

   * GET - /api/reports/rep-performance : view dashboards(wih all leads) (only by manager)
      -header: Authorization : Bearer token
           Content-type: application/json
        
## Tables(Db)

1. users
2. activities
3. leads

## Relationships

User        ->     Lead 
(hasMany)         (belongsTo)

Lead       ->      Activity
(hasMany)          (belongsTo)

User        ->     Activity
(hasMany)          (belongsTo)


## Commands

- run : php artisan serve
- make model & migration: php artisan make:Model model_name -m
- make controller: php artisan make:Controller controller_name
- make resource : php artisan make:Resource resource_name
- make request class : php artisan make:Request request_name
- run migration : php artisan migrate
- running seeding : php artisan db:seed
- running migration and seeding : php artisan migrate:fresh --seed

## Future Improvements
- We can get build the frontend and include more features of adding files along with activities.
- We may include email triggers or application notifications for any lead if added or activities changed.

## Assumption
- Assuming it as a small b2b sales organization,where potential customers come and enquires/shows interest.
