-- Postgres runs this once, when its data volume is first created.
-- Tests get their own database so they never touch your development data.
CREATE DATABASE shiftmatch_test;
