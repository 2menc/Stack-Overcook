-- Database Section
-- ________________

-- Hyphens are not allowed in unquoted identifiers: use underscores
create database if not exists stack_overcook
     character set utf8mb4
     collate utf8mb4_unicode_ci;
use stack_overcook;


-- Tables Section
-- ______________
-- Referenced tables are created first

create table Categories (
     categoryName varchar(50) not null,
     constraint IDCategory primary key (categoryName));

create table Tags (
     keyword varchar(50) not null,
     constraint IDTag primary key (keyword));

create table Ingredients (
     name varchar(100) not null,
     constraint IDIngredient primary key (name));

create table Users (
     username varchar(50) not null,
     email varchar(255) not null,
     password varchar(255) not null,          -- room for password_hash() output
     userType char(1) not null default 'U',   -- 'U' = user, 'A' = admin
     constraint IDUser primary key (email),
     constraint UQUser_username unique (username),
     constraint CKUser_type check (userType in ('U', 'A')));

create table Recipes (
     recipeId int unsigned not null auto_increment,   -- surrogate key replacing the compound attribute
     name varchar(100) not null,
     description text not null,
     image varchar(255) not null,              -- path/filename of the uploaded photo
     authorEmail varchar(255) not null,        -- mandatory creator (was table Creation)
     categoryName varchar(50) not null,        -- mandatory category (was table Categorization)
     constraint IDRecipe_ID primary key (recipeId));

create table Compositions (
     name varchar(100) not null,
     recipeId int unsigned not null,
     quantity decimal(8,2),                    -- null allowed for "q.b." ingredients
     unit varchar(20) not null,
     constraint IDComposition primary key (name, recipeId));

create table Favourites (
     email varchar(255) not null,
     recipeId int unsigned not null,
     constraint IDFavourites primary key (email, recipeId));

create table Identifications (
     keyword varchar(50) not null,
     recipeId int unsigned not null,
     constraint IDIdentification primary key (keyword, recipeId));

create table Steps (
     stepId int unsigned not null auto_increment,
     number int unsigned not null,
     description text not null,
     recipeId int unsigned not null,
     constraint IDStep primary key (stepId),
     constraint UQStep_recipe_number unique (recipeId, number));


-- Constraints Section
-- ___________________
-- ON DELETE CASCADE on recipe FKs: deleting a recipe removes its rows everywhere.
-- ON UPDATE CASCADE on Tags/Users/Categories keys: renaming a keyword, email or category propagates.

alter table Recipes add constraint FKRec_Use
     foreign key (authorEmail)
     references Users (email)
     on update cascade;                        -- restrict on delete: a user with recipes cannot be deleted

alter table Recipes add constraint FKRec_Cat
     foreign key (categoryName)
     references Categories (categoryName)
     on update cascade;

alter table Compositions add constraint FKCom_Rec
     foreign key (recipeId)
     references Recipes (recipeId)
     on delete cascade;

alter table Compositions add constraint FKCom_Ing
     foreign key (name)
     references Ingredients (name)
     on update cascade;

alter table Favourites add constraint FKFav_Rec
     foreign key (recipeId)
     references Recipes (recipeId)
     on delete cascade;

alter table Favourites add constraint FKFav_Use
     foreign key (email)
     references Users (email)
     on update cascade on delete cascade;

alter table Identifications add constraint FKIde_Rec
     foreign key (recipeId)
     references Recipes (recipeId)
     on delete cascade;

alter table Identifications add constraint FKIde_Tag
     foreign key (keyword)
     references Tags (keyword)
     on update cascade on delete cascade;

alter table Steps add constraint FKSte_Rec
     foreign key (recipeId)
     references Recipes (recipeId)
     on delete cascade;

-- Not implemented in MySQL (CHECK cannot contain subqueries).
-- Enforce in the application layer (PHP) when saving a recipe:
--   every recipe must have at least one row in Compositions and at least one in Steps.