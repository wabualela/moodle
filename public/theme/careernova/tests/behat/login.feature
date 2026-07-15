@theme @theme_careernova
Feature: Career Nova branded login page
  In order to sign in to the institute
  As a visitor
  I need to see the branded side-by-side login page

  Scenario: Login page shows the brand panel and the login form
    Given I am on login page
    Then I should see "Welcome back"
    And I should see "Sign in to access your courses, track your progress and earn accredited certificates."
    And "Log in" "button" should exist

  Scenario: Login form authenticates a user
    Given the following "users" exist:
      | username | firstname | lastname | email             |
      | student1 | Ahmed     | Musa     | ahmed@example.com |
    When I log in as "student1"
    Then I should see "Ahmed Musa" in the ".usermenu" "css_element"
