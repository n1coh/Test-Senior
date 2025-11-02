<?php

declare(strict_types=1);

use App\Application\Command\ParkVehicleCommand;
use App\Application\Command\ParkVehicleCommandHandler;
use App\Application\Command\RegisterVehicleCommand;
use App\Application\Command\RegisterVehicleCommandHandler;
use App\Domain\Entity\Fleet;
use App\Domain\Entity\Vehicle;
use App\Domain\Exception\InvalidLocationException;
use App\Domain\Exception\VehicleAlreadyParkedAtLocationException;
use App\Domain\Exception\VehicleAlreadyRegisteredException;
use App\Domain\ValueObject\Location;
use App\Infra\Persistence\InMemoryFleetRepository;
use Behat\Behat\Context\Context;

class FeatureContext implements Context
{
    private InMemoryFleetRepository $fleetRepository;
    private RegisterVehicleCommandHandler $registerVehicleHandler;
    private ParkVehicleCommandHandler $parkVehicleHandler;

    private ?string $myUserId = null;
    private ?string $otherUserId = null;
    private ?Vehicle $vehicle = null;
    private ?Location $location = null;
    private ?\Throwable $lastException = null;

    // For Location testing
    private float $testLatitude = 0.0;
    private float $testLongitude = 0.0;
    private ?float $testAltitude = null;
    private ?Location $testLocation = null;
    private ?Location $anotherLocation = null;
    private ?float $calculatedDistance = null;
    /** @var array<string, mixed>|null */
    private ?array $locationArray = null;

    public function __construct()
    {
        $this->fleetRepository = new InMemoryFleetRepository();
        $this->registerVehicleHandler = new RegisterVehicleCommandHandler($this->fleetRepository);
        $this->parkVehicleHandler = new ParkVehicleCommandHandler($this->fleetRepository);
    }

    /**
     * @Given my fleet
     */
    public function myFleet(): void
    {
        $this->myUserId = uniqid('user_', true);
    }

    /**
     * @Given the fleet of another user
     */
    public function theFleetOfAnotherUser(): void
    {
        $this->otherUserId = uniqid('other_user_', true);
    }

    /**
     * @Given a vehicle
     */
    public function aVehicle(): void
    {
        $this->vehicle = new Vehicle(uniqid('PLATE-', true));
    }

    /**
     * @Given a location
     */
    public function aLocation(): void
    {
        $this->location = new Location(48.8566, 2.3522);
    }

    /**
     * @When I register this vehicle into my fleet
     */
    public function iRegisterThisVehicleIntoMyFleet(): void
    {
        $command = new RegisterVehicleCommand(
            $this->myUserId,
            $this->vehicle->plateNumber()
        );

        $this->registerVehicleHandler->handle($command);
    }

    /**
     * @Given I have registered this vehicle into my fleet
     */
    public function iHaveRegisteredThisVehicleIntoMyFleet(): void
    {
        $this->iRegisterThisVehicleIntoMyFleet();
    }

    /**
     * @Given this vehicle has been registered into the other user's fleet
     */
    public function thisVehicleHasBeenRegisteredIntoTheOtherUsersFleet(): void
    {
        $command = new RegisterVehicleCommand(
            $this->otherUserId,
            $this->vehicle->plateNumber()
        );

        $this->registerVehicleHandler->handle($command);
    }

    /**
     * @When I try to register this vehicle into my fleet
     */
    public function iTryToRegisterThisVehicleIntoMyFleet(): void
    {
        try {
            $this->iRegisterThisVehicleIntoMyFleet();
        } catch (\Throwable $e) {
            $this->lastException = $e;
        }
    }

    /**
     * @Then this vehicle should be part of my vehicle fleet
     */
    public function thisVehicleShouldBePartOfMyVehicleFleet(): void
    {
        $fleet = $this->fleetRepository->findByUserId($this->myUserId);

        if ($fleet === null) {
            throw new \RuntimeException('Fleet not found');
        }

        if (!$fleet->hasVehicle($this->vehicle->plateNumber())) {
            throw new \RuntimeException('Vehicle not found in fleet');
        }
    }

    /**
     * @Then I should be informed this this vehicle has already been registered into my fleet
     */
    public function iShouldBeInformedThisThisVehicleHasAlreadyBeenRegisteredIntoMyFleet(): void
    {
        if (!$this->lastException instanceof VehicleAlreadyRegisteredException) {
            throw new \RuntimeException(
                'Expected VehicleAlreadyRegisteredException, got ' . get_class($this->lastException ?? new \stdClass())
            );
        }
    }

    /**
     * @When I park my vehicle at this location
     */
    public function iParkMyVehicleAtThisLocation(): void
    {
        $command = new ParkVehicleCommand(
            $this->myUserId,
            $this->vehicle->plateNumber(),
            $this->location->latitude(),
            $this->location->longitude(),
            $this->location->altitude()
        );

        $this->parkVehicleHandler->handle($command);
    }

    /**
     * @Given my vehicle has been parked into this location
     */
    public function myVehicleHasBeenParkedIntoThisLocation(): void
    {
        $this->iParkMyVehicleAtThisLocation();
    }

    /**
     * @When I try to park my vehicle at this location
     */
    public function iTryToParkMyVehicleAtThisLocation(): void
    {
        try {
            $this->iParkMyVehicleAtThisLocation();
        } catch (\Throwable $e) {
            $this->lastException = $e;
        }
    }

    /**
     * @Then the known location of my vehicle should verify this location
     */
    public function theKnownLocationOfMyVehicleShouldVerifyThisLocation(): void
    {
        $fleet = $this->fleetRepository->findByUserId($this->myUserId);

        if ($fleet === null) {
            throw new \RuntimeException('Fleet not found');
        }

        $vehicle = $fleet->getVehicle($this->vehicle->plateNumber());

        if ($vehicle === null) {
            throw new \RuntimeException('Vehicle not found in fleet');
        }

        $location = $vehicle->location();

        if ($location === null) {
            throw new \RuntimeException('Vehicle has no location');
        }

        if (!$location->equals($this->location)) {
            throw new \RuntimeException('Vehicle location does not match expected location');
        }
    }

    /**
     * @Then I should be informed that my vehicle is already parked at this location
     */
    public function iShouldBeInformedThatMyVehicleIsAlreadyParkedAtThisLocation(): void
    {
        if (!$this->lastException instanceof VehicleAlreadyParkedAtLocationException) {
            throw new \RuntimeException(
                'Expected VehicleAlreadyParkedAtLocationException, got ' . get_class($this->lastException ?? new \stdClass())
            );
        }
    }

    // ==================== Location Value Object Tests ====================

    /**
     * @Given a valid latitude of :latitude and longitude of :longitude
     */
    public function aValidLatitudeAndLongitude(float $latitude, float $longitude): void
    {
        $this->testLatitude = $latitude;
        $this->testLongitude = $longitude;
        $this->testAltitude = null;
    }

    /**
     * @Given a valid latitude of :latitude and longitude of :longitude and altitude of :altitude
     */
    public function aValidLatitudeAndLongitudeAndAltitude(float $latitude, float $longitude, float $altitude): void
    {
        $this->testLatitude = $latitude;
        $this->testLongitude = $longitude;
        $this->testAltitude = $altitude;
    }

    /**
     * @Given an invalid latitude of :latitude and longitude of :longitude
     */
    public function anInvalidLatitudeAndLongitude(float $latitude, float $longitude): void
    {
        $this->testLatitude = $latitude;
        $this->testLongitude = $longitude;
        $this->testAltitude = null;
    }

    /**
     * @Given a valid latitude of :latitude and invalid longitude of :longitude
     */
    public function aValidLatitudeAndInvalidLongitude(float $latitude, float $longitude): void
    {
        $this->testLatitude = $latitude;
        $this->testLongitude = $longitude;
        $this->testAltitude = null;
    }

    /**
     * @When I create a location with these coordinates
     */
    public function iCreateALocationWithTheseCoordinates(): void
    {
        $this->testLocation = new Location(
            $this->testLatitude,
            $this->testLongitude,
            $this->testAltitude
        );
    }

    /**
     * @When I try to create a location with these coordinates
     */
    public function iTryToCreateALocationWithTheseCoordinates(): void
    {
        try {
            $this->iCreateALocationWithTheseCoordinates();
        } catch (\Throwable $e) {
            $this->lastException = $e;
        }
    }

    /**
     * @Then the location should be created successfully
     */
    public function theLocationShouldBeCreatedSuccessfully(): void
    {
        if ($this->testLocation === null) {
            throw new \RuntimeException('Location was not created');
        }
    }

    /**
     * @Then the location should have latitude :latitude
     */
    public function theLocationShouldHaveLatitude(float $latitude): void
    {
        if ($this->testLocation === null) {
            throw new \RuntimeException('No location to check');
        }

        if ($this->testLocation->latitude() !== $latitude) {
            throw new \RuntimeException(
                sprintf('Expected latitude %f, got %f', $latitude, $this->testLocation->latitude())
            );
        }
    }

    /**
     * @Then the location should have longitude :longitude
     */
    public function theLocationShouldHaveLongitude(float $longitude): void
    {
        if ($this->testLocation === null) {
            throw new \RuntimeException('No location to check');
        }

        if ($this->testLocation->longitude() !== $longitude) {
            throw new \RuntimeException(
                sprintf('Expected longitude %f, got %f', $longitude, $this->testLocation->longitude())
            );
        }
    }

    /**
     * @Then the location should have altitude :altitude
     */
    public function theLocationShouldHaveAltitude(float $altitude): void
    {
        if ($this->testLocation === null) {
            throw new \RuntimeException('No location to check');
        }

        if ($this->testLocation->altitude() !== $altitude) {
            throw new \RuntimeException(
                sprintf('Expected altitude %f, got %f', $altitude, $this->testLocation->altitude() ?? 0.0)
            );
        }
    }

    /**
     * @Then I should be informed that the latitude is invalid
     */
    public function iShouldBeInformedThatTheLatitudeIsInvalid(): void
    {
        if (!$this->lastException instanceof InvalidLocationException) {
            throw new \RuntimeException(
                'Expected InvalidLocationException, got ' . get_class($this->lastException ?? new \stdClass())
            );
        }

        if (!str_contains($this->lastException->getMessage(), 'Latitude')) {
            throw new \RuntimeException('Exception should mention latitude');
        }
    }

    /**
     * @Then I should be informed that the longitude is invalid
     */
    public function iShouldBeInformedThatTheLongitudeIsInvalid(): void
    {
        if (!$this->lastException instanceof InvalidLocationException) {
            throw new \RuntimeException(
                'Expected InvalidLocationException, got ' . get_class($this->lastException ?? new \stdClass())
            );
        }

        if (!str_contains($this->lastException->getMessage(), 'Longitude')) {
            throw new \RuntimeException('Exception should mention longitude');
        }
    }

    /**
     * @Given a location at latitude :latitude and longitude :longitude
     */
    public function aLocationAtLatitudeAndLongitude(float $latitude, float $longitude): void
    {
        $this->testLocation = new Location($latitude, $longitude);
    }

    /**
     * @Given a location at latitude :latitude and longitude :longitude with altitude :altitude
     */
    public function aLocationAtLatitudeAndLongitudeWithAltitude(float $latitude, float $longitude, float $altitude): void
    {
        $this->testLocation = new Location($latitude, $longitude, $altitude);
    }

    /**
     * @Given another location at latitude :latitude and longitude :longitude
     */
    public function anotherLocationAtLatitudeAndLongitude(float $latitude, float $longitude): void
    {
        $this->anotherLocation = new Location($latitude, $longitude);
    }

    /**
     * @Then the two locations should be equal
     */
    public function theTwoLocationsShouldBeEqual(): void
    {
        if ($this->testLocation === null || $this->anotherLocation === null) {
            throw new \RuntimeException('Both locations must be set');
        }

        if (!$this->testLocation->equals($this->anotherLocation)) {
            throw new \RuntimeException('Locations should be equal but are not');
        }
    }

    /**
     * @Then the two locations should not be equal
     */
    public function theTwoLocationsShouldNotBeEqual(): void
    {
        if ($this->testLocation === null || $this->anotherLocation === null) {
            throw new \RuntimeException('Both locations must be set');
        }

        if ($this->testLocation->equals($this->anotherLocation)) {
            throw new \RuntimeException('Locations should not be equal but are');
        }
    }

    /**
     * @When I calculate the distance between them
     */
    public function iCalculateTheDistanceBetweenThem(): void
    {
        if ($this->testLocation === null || $this->anotherLocation === null) {
            throw new \RuntimeException('Both locations must be set');
        }

        $this->calculatedDistance = $this->testLocation->distanceTo($this->anotherLocation);
    }

    /**
     * @Then the distance should be approximately :distance kilometers
     */
    public function theDistanceShouldBeApproximatelyKilometers(float $distance): void
    {
        if ($this->calculatedDistance === null) {
            throw new \RuntimeException('Distance was not calculated');
        }

        $tolerance = 1.0; // 1 km tolerance
        $diff = abs($this->calculatedDistance - $distance);

        if ($diff > $tolerance) {
            throw new \RuntimeException(
                sprintf(
                    'Expected distance approximately %f km, got %f km (difference: %f km)',
                    $distance,
                    $this->calculatedDistance,
                    $diff
                )
            );
        }
    }

    /**
     * @When I convert the location to an array
     */
    public function iConvertTheLocationToAnArray(): void
    {
        if ($this->testLocation === null) {
            throw new \RuntimeException('No location to convert');
        }

        $this->locationArray = $this->testLocation->toArray();
    }

    /**
     * @Then the array should contain latitude :latitude
     */
    public function theArrayShouldContainLatitude(float $latitude): void
    {
        if ($this->locationArray === null) {
            throw new \RuntimeException('No array to check');
        }

        if (!isset($this->locationArray['latitude']) || $this->locationArray['latitude'] !== $latitude) {
            throw new \RuntimeException(
                sprintf('Expected latitude %f in array, got %f', $latitude, $this->locationArray['latitude'] ?? 0.0)
            );
        }
    }

    /**
     * @Then the array should contain longitude :longitude
     */
    public function theArrayShouldContainLongitude(float $longitude): void
    {
        if ($this->locationArray === null) {
            throw new \RuntimeException('No array to check');
        }

        if (!isset($this->locationArray['longitude']) || $this->locationArray['longitude'] !== $longitude) {
            throw new \RuntimeException(
                sprintf('Expected longitude %f in array, got %f', $longitude, $this->locationArray['longitude'] ?? 0.0)
            );
        }
    }

    /**
     * @Then the array should contain altitude :altitude
     */
    public function theArrayShouldContainAltitude(float $altitude): void
    {
        if ($this->locationArray === null) {
            throw new \RuntimeException('No array to check');
        }

        if (!isset($this->locationArray['altitude']) || $this->locationArray['altitude'] !== $altitude) {
            throw new \RuntimeException(
                sprintf('Expected altitude %f in array, got %f', $altitude, $this->locationArray['altitude'] ?? 0.0)
            );
        }
    }

    /**
     * @Given an array with latitude :latitude, longitude :longitude and altitude :altitude
     */
    public function anArrayWithLatitudeLongitudeAndAltitude(float $latitude, float $longitude, float $altitude): void
    {
        $this->locationArray = [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'altitude' => $altitude
        ];
    }

    /**
     * @When I create a location from this array
     */
    public function iCreateALocationFromThisArray(): void
    {
        if ($this->locationArray === null) {
            throw new \RuntimeException('No array to create location from');
        }

        $this->testLocation = Location::fromArray($this->locationArray);
    }
}