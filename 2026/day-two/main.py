with open("day-two/input.txt") as file:
    instructions = list(file.read())

base_pattern = ["r", "o", "y", "g", "b", "v"]


class Robot:
    def __init__(
        self, start_point: str, waypoint_pattern: list, instructions: list
    ) -> None:
        self._start_point = start_point
        self._waypoint_pattern = waypoint_pattern
        self._instructions = instructions
        self.distance_travelled = 0

    def walk(self) -> None:
        current_position_index = self._waypoint_pattern.index(self._start_point)
        distance_travelled = 0

        for waypoint in self._instructions:
            waypoint_index = self._waypoint_pattern.index(waypoint)
            distance = waypoint_index - current_position_index
            if waypoint_index <= current_position_index:
                distance += len(self._waypoint_pattern)
            distance_travelled += distance
            current_position_index = waypoint_index

        self.distance_travelled = distance_travelled


class OptimizedRobot(Robot):
    def __init__(
        self, start_point: str, waypoint_pattern: list, instructions: list
    ) -> None:
        super().__init__(start_point, waypoint_pattern, instructions)
        self._optimize_instructions()

    def _optimize_instructions(self) -> None:
        start_point_index = self._waypoint_pattern.index(self._start_point)
        sorting_keys = (
            self._waypoint_pattern[-start_point_index:]
            + self._waypoint_pattern[:-start_point_index]
        )
        sorting_keys[1:6] = sorting_keys[1:6][::-1]

        self._instructions.sort(key=lambda x: sorting_keys.index(x))


# Robots!
first_robot = Robot("r", base_pattern, instructions)
first_robot.walk()

second_robot = OptimizedRobot("r", base_pattern, instructions)
second_robot.walk()

# Print output
print(
    f"Distance travelled with original instructions: {first_robot.distance_travelled}"
)

print(
    f"Distance travelled with optimized instructions: {second_robot.distance_travelled}"
)
