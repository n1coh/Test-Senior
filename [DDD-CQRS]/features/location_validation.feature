Feature: Location Value Object

    In order to ensure data integrity
    As a domain model
    I should validate location coordinates and provide immutability

  Scenario: Create a valid location
    Given a valid latitude of 48.8566 and longitude of 2.3522
    When I create a location with these coordinates
    Then the location should be created successfully
    And the location should have latitude 48.8566
    And the location should have longitude 2.3522

  Scenario: Create a location with altitude
    Given a valid latitude of 48.8566 and longitude of 2.3522 and altitude of 35.0
    When I create a location with these coordinates
    Then the location should be created successfully
    And the location should have altitude 35.0

  Scenario: Reject invalid latitude (too high)
    Given an invalid latitude of 95.0 and longitude of 2.3522
    When I try to create a location with these coordinates
    Then I should be informed that the latitude is invalid

  Scenario: Reject invalid latitude (too low)
    Given an invalid latitude of -95.0 and longitude of 2.3522
    When I try to create a location with these coordinates
    Then I should be informed that the latitude is invalid

  Scenario: Reject invalid longitude (too high)
    Given a valid latitude of 48.8566 and invalid longitude of 185.0
    When I try to create a location with these coordinates
    Then I should be informed that the longitude is invalid

  Scenario: Reject invalid longitude (too low)
    Given a valid latitude of 48.8566 and invalid longitude of -185.0
    When I try to create a location with these coordinates
    Then I should be informed that the longitude is invalid

  Scenario: Two locations with same coordinates are equal
    Given a location at latitude 48.8566 and longitude 2.3522
    And another location at latitude 48.8566 and longitude 2.3522
    Then the two locations should be equal

  Scenario: Two locations with different coordinates are not equal
    Given a location at latitude 48.8566 and longitude 2.3522
    And another location at latitude 51.5074 and longitude -0.1278
    Then the two locations should not be equal

  Scenario: Calculate distance between two locations
    Given a location at latitude 48.8566 and longitude 2.3522
    And another location at latitude 51.5074 and longitude -0.1278
    When I calculate the distance between them
    Then the distance should be approximately 344 kilometers

  Scenario: Convert location to array
    Given a location at latitude 48.8566 and longitude 2.3522 with altitude 35.0
    When I convert the location to an array
    Then the array should contain latitude 48.8566
    And the array should contain longitude 2.3522
    And the array should contain altitude 35.0

  Scenario: Create location from array
    Given an array with latitude 40.7128, longitude -74.0060 and altitude 10.0
    When I create a location from this array
    Then the location should be created successfully
    And the location should have latitude 40.7128
    And the location should have longitude -74.0060
    And the location should have altitude 10.0