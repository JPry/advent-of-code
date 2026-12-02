import { Point } from "../types/Map";

class AocMap {
    private readonly map: any[];
    private readonly lastRowIndex: number = -1;
    private readonly lastColIndex: number = -1;

    constructor(map: any[]) {
        this.map = map;
        this.lastRowIndex = map.length - 1;
        this.lastColIndex = map[0]?.length - 1 || -1;
    }

    static createOfSize(rows: number, cols: number, initialValue: any = null): AocMap {
        const map: any[][] = Array.from({ length: rows }, () =>
            Array.from({ length: cols }, () => initialValue)
        );
        return new AocMap(map);
    }

    getValueAt(point: Point): any {
        this.validatePoint(point);
        return this.map[point.row][point.col];
    }

    setValueAt(point: Point, value: any): void {
        this.validatePoint(point);
        this.map[point.row][point.col] = value;
    }

    getPointsAround(point: Point): Point[] {
        this.validatePoint(point);
        const directions: Point[] = [
            {row: point.row - 1, col: point.col - 1}, // up/left
            {row: point.row - 1, col: point.col},     // up
            {row: point.row - 1, col: point.col + 1}, // up/right
            {row: point.row, col: point.col - 1},     // left
            {row: point.row, col: point.col + 1},     // right
            {row: point.row + 1, col: point.col - 1}, // down/left
            {row: point.row + 1, col: point.col},     // down
            {row: point.row + 1, col: point.col + 1}  // down/right
        ];

        return directions.filter(this.isValidPoint.bind(this));
    }



    private isValidPoint(point: Point): boolean {
        return (
            point.row >= 0 &&
            point.row <= this.lastRowIndex &&
            point.col >= 0 &&
            point.col <= this.lastColIndex
        );
    }

    private validatePoint(point: Point): void {
        if (!this.isValidPoint(point)) {
            throw new Error(`Point (${point.row}, ${point.col}) is out of bounds.`);
        }
    }
}

export default AocMap;
