<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private ?string $sellerUserIdType = null;

    private const TABLES = [
        'users',
        'pembelis',
        'penjuals',
        'tb_produk',
        'keranjangs',
        'item_keranjangs',
        'pesanans',
        'detail_pesanans',
        'pembayarans',
        'notifikasis',
    ];

    private const REQUIRED_COLUMNS_FOR_EMPTY_TABLES = [
        'pembelis' => ['id_user'],
        'penjuals' => ['id_user', 'nama_toko', 'rating'],
        'keranjangs' => ['id_pembeli', 'tanggal_dibuat'],
        'item_keranjangs' => ['id_keranjang', 'id_produk', 'jumlah', 'subtotal'],
        'pesanans' => ['id_pembeli', 'tanggal_pesan', 'status_pesanan', 'total_harga', 'alamat_pengiriman'],
        'detail_pesanans' => ['id_pesanan', 'id_produk', 'jumlah', 'harga_satuan'],
        'pembayarans' => ['id_pesanan', 'metode_pembayaran', 'status_pembayaran'],
        'notifikasis' => ['id_user', 'jenis_notifikasi', 'isi_pesan', 'status_baca', 'tanggal_kirim'],
    ];

    private const UNIQUE_INDEXES = [
        ['table' => 'pembelis', 'columns' => ['id_user'], 'name' => 'pembelis_id_user_unique'],
        ['table' => 'penjuals', 'columns' => ['id_user'], 'name' => 'penjuals_id_user_unique'],
        ['table' => 'keranjangs', 'columns' => ['id_pembeli'], 'name' => 'keranjangs_id_pembeli_unique'],
        [
            'table' => 'item_keranjangs',
            'columns' => ['id_keranjang', 'id_produk'],
            'name' => 'item_keranjangs_id_keranjang_id_produk_unique',
        ],
        ['table' => 'pembayarans', 'columns' => ['id_pesanan'], 'name' => 'pembayarans_id_pesanan_unique'],
    ];

    private const FOREIGN_KEYS = [
        [
            'table' => 'pembelis',
            'column' => 'id_user',
            'parent' => 'users',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'pembelis_id_user_foreign',
        ],
        [
            'table' => 'tb_produk',
            'column' => 'id_penjual',
            'parent' => 'penjuals',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'tb_produk_id_penjual_foreign',
        ],
        [
            'table' => 'keranjangs',
            'column' => 'id_pembeli',
            'parent' => 'pembelis',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'keranjangs_id_pembeli_foreign',
        ],
        [
            'table' => 'item_keranjangs',
            'column' => 'id_keranjang',
            'parent' => 'keranjangs',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'item_keranjangs_id_keranjang_foreign',
        ],
        [
            'table' => 'item_keranjangs',
            'column' => 'id_produk',
            'parent' => 'tb_produk',
            'parent_column' => 'id_produk',
            'on_delete' => 'CASCADE',
            'name' => 'item_keranjangs_id_produk_foreign',
        ],
        [
            'table' => 'pesanans',
            'column' => 'id_pembeli',
            'parent' => 'pembelis',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'pesanans_id_pembeli_foreign',
        ],
        [
            'table' => 'detail_pesanans',
            'column' => 'id_pesanan',
            'parent' => 'pesanans',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'detail_pesanans_id_pesanan_foreign',
        ],
        [
            'table' => 'detail_pesanans',
            'column' => 'id_produk',
            'parent' => 'tb_produk',
            'parent_column' => 'id_produk',
            'on_delete' => 'RESTRICT',
            'name' => 'detail_pesanans_id_produk_foreign',
        ],
        [
            'table' => 'pembayarans',
            'column' => 'id_pesanan',
            'parent' => 'pesanans',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'pembayarans_id_pesanan_foreign',
        ],
        [
            'table' => 'notifikasis',
            'column' => 'id_user',
            'parent' => 'users',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'notifikasis_id_user_foreign',
        ],
        [
            'table' => 'penjuals',
            'column' => 'id_user',
            'parent' => 'users',
            'parent_column' => 'id',
            'on_delete' => 'CASCADE',
            'name' => 'penjuals_id_user_foreign',
        ],
    ];

    public function up(): void
    {
        $this->assertRequiredTablesExist();
        $this->assertRequiredParentColumnsExist();
        $this->assertMissingRequiredColumnsAreSafeToAdd();

        $this->assertUniqueIndexesAreSafe();
        $this->assertForeignKeysAreSafe();

        $this->makeSellerUserIdRequired();
        $this->restoreColumns();
        $this->restoreUniqueIndexes();
        $this->restoreForeignKeys();
    }

    public function down(): void
    {
        throw new RuntimeException(
            'Schema recovery is forward-only; rolling it back could remove application data.'
        );
    }

    private function assertRequiredTablesExist(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                throw new RuntimeException("Required table [{$table}] does not exist; recovery will not create or replace tables.");
            }
        }
    }

    private function assertRequiredParentColumnsExist(): void
    {
        foreach (self::FOREIGN_KEYS as $foreignKey) {
            if (! Schema::hasColumn($foreignKey['parent'], $foreignKey['parent_column'])) {
                throw new RuntimeException(
                    "Foreign key parent [{$foreignKey['parent']}.{$foreignKey['parent_column']}] does not exist."
                );
            }
        }

        $this->sellerUserIdType = $this->columnType('users', 'id');
        if ($this->sellerUserIdType === null || ! $this->isSafeIntegerColumnType($this->sellerUserIdType)) {
            throw new RuntimeException('The type of [users.id] is not a supported integer foreign-key type.');
        }

        if (DB::getDriverName() === 'sqlite' && $this->sellerUserIdType !== 'integer') {
            throw new RuntimeException('SQLite recovery requires [users.id] to use the INTEGER type.');
        }
    }

    private function assertMissingRequiredColumnsAreSafeToAdd(): void
    {
        foreach (self::REQUIRED_COLUMNS_FOR_EMPTY_TABLES as $table => $columns) {
            $hasMissingRequiredColumn = collect($columns)
                ->contains(fn (string $column) => ! Schema::hasColumn($table, $column));

            if ($hasMissingRequiredColumn && DB::table($table)->exists()) {
                throw new RuntimeException(
                    "Table [{$table}] contains rows while required columns are missing; backfill must be planned before schema recovery."
                );
            }
        }
    }

    private function restoreColumns(): void
    {
        $this->addColumnIfMissing('pembelis', 'id_user', fn (Blueprint $table) => $table->foreignId('id_user'));
        $this->addColumnIfMissing('pembelis', 'tanggal_lahir', fn (Blueprint $table) => $table->date('tanggal_lahir')->nullable());
        $this->addColumnIfMissing('pembelis', 'alamat_pengiriman', fn (Blueprint $table) => $table->text('alamat_pengiriman')->nullable());

        $this->addSellerUserIdIfMissing();
        $this->addColumnIfMissing('penjuals', 'nama_toko', fn (Blueprint $table) => $table->string('nama_toko')->default('Toko Fashion'));
        $this->addColumnIfMissing('penjuals', 'deskripsi_toko', fn (Blueprint $table) => $table->text('deskripsi_toko')->nullable());
        $this->addColumnIfMissing('penjuals', 'rating', fn (Blueprint $table) => $table->decimal('rating', 3, 2)->default(5.00));

        $this->addColumnIfMissing('keranjangs', 'id_pembeli', fn (Blueprint $table) => $table->foreignId('id_pembeli'));
        $this->addColumnIfMissing('keranjangs', 'tanggal_dibuat', fn (Blueprint $table) => $table->dateTime('tanggal_dibuat')->useCurrent());

        $this->addColumnIfMissing('item_keranjangs', 'id_keranjang', fn (Blueprint $table) => $table->foreignId('id_keranjang'));
        $this->addColumnIfMissing('item_keranjangs', 'id_produk', fn (Blueprint $table) => $table->unsignedBigInteger('id_produk'));
        $this->addColumnIfMissing('item_keranjangs', 'jumlah', fn (Blueprint $table) => $table->integer('jumlah')->default(1));
        $this->addColumnIfMissing('item_keranjangs', 'subtotal', fn (Blueprint $table) => $table->decimal('subtotal', 12, 2));

        $this->addColumnIfMissing('pesanans', 'id_pembeli', fn (Blueprint $table) => $table->foreignId('id_pembeli'));
        $this->addColumnIfMissing('pesanans', 'tanggal_pesan', fn (Blueprint $table) => $table->dateTime('tanggal_pesan')->useCurrent());
        $this->addColumnIfMissing('pesanans', 'status_pesanan', fn (Blueprint $table) => $table->string('status_pesanan')->default('menunggu_pembayaran'));
        $this->addColumnIfMissing('pesanans', 'total_harga', fn (Blueprint $table) => $table->decimal('total_harga', 12, 2)->default(0));
        $this->addColumnIfMissing('pesanans', 'alamat_pengiriman', fn (Blueprint $table) => $table->text('alamat_pengiriman'));

        $this->addColumnIfMissing('detail_pesanans', 'id_pesanan', fn (Blueprint $table) => $table->foreignId('id_pesanan'));
        $this->addColumnIfMissing('detail_pesanans', 'id_produk', fn (Blueprint $table) => $table->unsignedBigInteger('id_produk'));
        $this->addColumnIfMissing('detail_pesanans', 'jumlah', fn (Blueprint $table) => $table->integer('jumlah'));
        $this->addColumnIfMissing('detail_pesanans', 'harga_satuan', fn (Blueprint $table) => $table->decimal('harga_satuan', 12, 2));

        $this->addColumnIfMissing('pembayarans', 'id_pesanan', fn (Blueprint $table) => $table->foreignId('id_pesanan'));
        $this->addColumnIfMissing('pembayarans', 'metode_pembayaran', fn (Blueprint $table) => $table->string('metode_pembayaran'));
        $this->addColumnIfMissing('pembayarans', 'status_pembayaran', fn (Blueprint $table) => $table->string('status_pembayaran')->default('belum_bayar'));
        $this->addColumnIfMissing('pembayarans', 'tanggal_bayar', fn (Blueprint $table) => $table->dateTime('tanggal_bayar')->nullable());
        $this->addColumnIfMissing('pembayarans', 'bukti_bayar', fn (Blueprint $table) => $table->string('bukti_bayar')->nullable());

        $this->addColumnIfMissing('notifikasis', 'id_user', fn (Blueprint $table) => $table->foreignId('id_user'));
        $this->addColumnIfMissing('notifikasis', 'jenis_notifikasi', fn (Blueprint $table) => $table->string('jenis_notifikasi'));
        $this->addColumnIfMissing('notifikasis', 'isi_pesan', fn (Blueprint $table) => $table->text('isi_pesan'));
        $this->addColumnIfMissing('notifikasis', 'status_baca', fn (Blueprint $table) => $table->boolean('status_baca')->default(false));
        $this->addColumnIfMissing('notifikasis', 'tanggal_kirim', fn (Blueprint $table) => $table->dateTime('tanggal_kirim')->useCurrent());
    }

    private function addColumnIfMissing(string $tableName, string $columnName, Closure $definition): void
    {
        if (Schema::hasColumn($tableName, $columnName)) {
            return;
        }

        Schema::table($tableName, $definition);
    }

    private function hasMissingColumns(string $table, array $columns): bool
    {
        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return true;
            }
        }

        return false;
    }

    private function makeSellerUserIdRequired(): void
    {
        if (! Schema::hasColumn('penjuals', 'id_user')) {
            return;
        }

        if (! $this->columnIsNullable('penjuals', 'id_user')) {
            return;
        }

        if (DB::getDriverName() !== 'mysql' || $this->sellerUserIdType === null) {
            throw new RuntimeException(
                'Making [penjuals.id_user] required requires the MySQL schema recovery path.'
            );
        }

        DB::statement(
            'ALTER TABLE `penjuals` MODIFY `id_user` ' . $this->sellerUserIdType . ' NOT NULL'
        );
    }

    private function addSellerUserIdIfMissing(): void
    {
        if (Schema::hasColumn('penjuals', 'id_user')) {
            return;
        }

        if ($this->sellerUserIdType === null) {
            throw new RuntimeException('The type of [users.id] must be validated before restoring [penjuals.id_user].');
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE `penjuals` ADD COLUMN `id_user` ' . $this->sellerUserIdType . ' NOT NULL'
            );
            return;
        }

        Schema::table('penjuals', function (Blueprint $table) {
            $table->foreignId('id_user');
        });
    }

    private function assertUniqueIndexesAreSafe(): void
    {
        foreach (self::UNIQUE_INDEXES as $index) {
            $table = $index['table'];
            $columns = $index['columns'];
            $hasMissingColumns = $this->hasMissingColumns($table, $columns);
            $matchingIndexExists = ! $hasMissingColumns
                && $this->hasIndexWithColumns($table, $columns, true);

            if (
                $this->indexNameExists($table, $index['name'])
                && ! $matchingIndexExists
            ) {
                throw new RuntimeException(
                    "Index name [{$index['name']}] already exists with a different definition."
                );
            }

            if ($hasMissingColumns) {
                if (DB::table($table)->exists()) {
                    throw new RuntimeException(
                        "Unique key [{$table}] references missing columns while rows exist."
                    );
                }

                continue;
            }

            foreach ($columns as $column) {
                if (DB::table($table)->whereNull($column)->exists()) {
                    throw new RuntimeException("Unique key [{$table}.{$column}] has NULL values; repair stopped.");
                }

                if (
                    $this->columnIsNullable($table, $column)
                    && ! ($table === 'penjuals' && $column === 'id_user')
                ) {
                    throw new RuntimeException(
                        "Unique key column [{$table}.{$column}] is nullable but the source schema requires NOT NULL."
                    );
                }
            }

            $duplicates = DB::table($table)
                ->select($columns)
                ->groupBy($columns)
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if ($duplicates) {
                throw new RuntimeException(
                    'Duplicate values exist for unique key [' . implode(', ', $columns) . "] on [{$table}]."
                );
            }
        }
    }

    private function assertForeignKeysAreSafe(): void
    {
        foreach (self::FOREIGN_KEYS as $foreignKey) {
            $table = $foreignKey['table'];
            $column = $foreignKey['column'];
            $parent = $foreignKey['parent'];
            $parentColumn = $foreignKey['parent_column'];

            if ($table === 'tb_produk' && $column === 'id_penjual' && ! Schema::hasColumn($table, $column)) {
                throw new RuntimeException(
                    'Foreign key column [tb_produk.id_penjual] is required from the existing product schema.'
                );
            }

            $this->assertCompatibleColumnTypes($table, $column, $parent, $parentColumn);

            $existingForeignKey = $this->foreignKeyForColumn($table, $column);
            if (
                $existingForeignKey !== null
                && (
                    $existingForeignKey['parent_table'] !== $parent
                    || $existingForeignKey['parent_column'] !== $parentColumn
                )
            ) {
                throw new RuntimeException(
                    "Existing foreign key on [{$table}.{$column}] references a different parent."
                );
            }

            if (
                $existingForeignKey !== null
                && $existingForeignKey['delete_rule'] !== $foreignKey['on_delete']
            ) {
                throw new RuntimeException(
                    "Existing foreign key on [{$table}.{$column}] has delete rule [{$existingForeignKey['delete_rule']}], expected [{$foreignKey['on_delete']}]."
                );
            }

            if (
                $existingForeignKey !== null
                && $table === 'penjuals'
                && $column === 'id_user'
                && $this->columnIsNullable($table, $column)
            ) {
                throw new RuntimeException(
                    'Nullable [penjuals.id_user] already has a foreign key; normalize it before recovery.'
                );
            }

            if (
                $table === 'penjuals'
                && $column === 'id_user'
                && Schema::hasColumn($table, $column)
                && $this->columnIsNullable($table, $column)
                && DB::getDriverName() !== 'mysql'
            ) {
                throw new RuntimeException(
                    'Nullable [penjuals.id_user] can only be normalized on MySQL without Doctrine DBAL.'
                );
            }

            if (
                $existingForeignKey === null
                && $this->foreignKeyNameExists($table, $foreignKey['name'])
            ) {
                throw new RuntimeException(
                    "Foreign key name [{$foreignKey['name']}] already exists with a different definition."
                );
            }

            if (! Schema::hasColumn($table, $column)) {
                if (DB::table($table)->exists()) {
                    throw new RuntimeException(
                        "Foreign key column [{$table}.{$column}] is missing while rows exist."
                    );
                }

                continue;
            }

            if (DB::table($table)->whereNull($column)->exists()) {
                throw new RuntimeException("Foreign key column [{$table}.{$column}] contains NULL values.");
            }

            if (
                $this->columnIsNullable($table, $column)
                && ! ($table === 'penjuals' && $column === 'id_user')
            ) {
                throw new RuntimeException(
                    "Foreign key column [{$table}.{$column}] is nullable but the source schema requires NOT NULL."
                );
            }

            $orphanExists = DB::table($table . ' as child')
                ->leftJoin($parent . ' as parent', 'child.' . $column, '=', 'parent.' . $parentColumn)
                ->whereNull('parent.' . $parentColumn)
                ->exists();

            if ($orphanExists) {
                throw new RuntimeException(
                    "Orphan references exist in [{$table}.{$column}] to [{$parent}.{$parentColumn}]."
                );
            }
        }
    }

    private function assertCompatibleColumnTypes(
        string $table,
        string $column,
        string $parentTable,
        string $parentColumn
    ): void {
        $parentType = $this->columnType($parentTable, $parentColumn);
        $childType = Schema::hasColumn($table, $column)
            ? $this->columnType($table, $column)
            : ($table === 'penjuals' && $column === 'id_user'
                ? $this->expectedForeignKeyColumnType($parentTable, $parentColumn)
                : $this->foreignKeyColumnTypeCreatedBySchemaBuilder());

        if (
            $childType === null
            || $parentType === null
            || ! $this->isSafeIntegerColumnType($childType)
            || ! $this->isSafeIntegerColumnType($parentType)
            || $childType !== $parentType
        ) {
            throw new RuntimeException(
                "Foreign key types are incompatible: [{$table}.{$column}]={$childType}; [{$parentTable}.{$parentColumn}]={$parentType}."
            );
        }
    }

    private function foreignKeyColumnTypeCreatedBySchemaBuilder(): string
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            return 'bigint unsigned';
        }

        if ($driver === 'sqlite') {
            return 'integer';
        }

        throw new RuntimeException("Schema recovery does not support database driver [{$driver}].");
    }

    private function isSafeIntegerColumnType(string $columnType): bool
    {
        return preg_match(
            '/\A(?:tinyint|smallint|mediumint|int|integer|bigint)(?:\(\d+\))?(?: unsigned)?\z/i',
            $columnType
        ) === 1;
    }

    private function expectedForeignKeyColumnType(string $parentTable, string $parentColumn): string
    {
        $parentType = $this->columnType($parentTable, $parentColumn);

        if ($parentType === null || ! $this->isSafeIntegerColumnType($parentType)) {
            throw new RuntimeException(
                "Foreign key parent [{$parentTable}.{$parentColumn}] does not use a supported integer type."
            );
        }

        return $parentType;
    }

    private function columnType(string $table, string $column): ?string
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            $type = DB::table('information_schema.COLUMNS')
                ->where('TABLE_SCHEMA', DB::connection()->getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('COLUMN_NAME', $column)
                ->value('COLUMN_TYPE');

            return $type === null ? null : strtolower((string) $type);
        }

        if ($driver === 'sqlite') {
            $tableInfo = DB::select('PRAGMA table_info(' . $this->quoteSqlite($table) . ')');
            foreach ($tableInfo as $columnInfo) {
                if ($columnInfo->name === $column) {
                    return strtolower((string) $columnInfo->type);
                }
            }

            return null;
        }

        throw new RuntimeException("Schema recovery does not support database driver [{$driver}].");
    }

    private function foreignKeyForColumn(string $table, string $column): ?array
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            $foreignKeys = DB::select(
                'SELECT ku.REFERENCED_TABLE_NAME AS parent_table, '
                    . 'ku.REFERENCED_COLUMN_NAME AS parent_column, rc.DELETE_RULE AS delete_rule '
                    . 'FROM information_schema.KEY_COLUMN_USAGE AS ku '
                    . 'JOIN information_schema.REFERENTIAL_CONSTRAINTS AS rc '
                    . 'ON ku.CONSTRAINT_SCHEMA = rc.CONSTRAINT_SCHEMA '
                    . 'AND ku.CONSTRAINT_NAME = rc.CONSTRAINT_NAME '
                    . 'AND ku.TABLE_NAME = rc.TABLE_NAME '
                    . 'WHERE ku.TABLE_SCHEMA = ? AND ku.TABLE_NAME = ? AND ku.COLUMN_NAME = ? '
                    . 'AND ku.REFERENCED_TABLE_NAME IS NOT NULL',
                [DB::connection()->getDatabaseName(), $table, $column]
            );

            if (count($foreignKeys) > 1) {
                throw new RuntimeException("Multiple foreign keys use [{$table}.{$column}].");
            }

            if ($foreignKeys === []) {
                return null;
            }

            return [
                'parent_table' => $foreignKeys[0]->parent_table,
                'parent_column' => $foreignKeys[0]->parent_column,
                'delete_rule' => strtoupper((string) $foreignKeys[0]->delete_rule),
            ];
        }

        if ($driver === 'sqlite') {
            $foreignKeys = DB::select('PRAGMA foreign_key_list(' . $this->quoteSqlite($table) . ')');
            foreach ($foreignKeys as $foreignKey) {
                if ($foreignKey->from === $column) {
                    return [
                        'parent_table' => $foreignKey->table,
                        'parent_column' => $foreignKey->to,
                        'delete_rule' => strtoupper((string) $foreignKey->on_delete),
                    ];
                }
            }

            return null;
        }

        throw new RuntimeException("Schema recovery does not support database driver [{$driver}].");
    }

    private function foreignKeyNameExists(string $table, string $name): bool
    {
        if (DB::getDriverName() === 'mysql') {
            return DB::table('information_schema.REFERENTIAL_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::connection()->getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('CONSTRAINT_NAME', $name)
                ->exists();
        }

        return false;
    }

    private function columnIsNullable(string $table, string $column): bool
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            $nullable = DB::table('information_schema.COLUMNS')
                ->where('TABLE_SCHEMA', DB::connection()->getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('COLUMN_NAME', $column)
                ->value('IS_NULLABLE');

            if ($nullable === null) {
                throw new RuntimeException("Column [{$table}.{$column}] does not exist.");
            }

            return strtoupper((string) $nullable) === 'YES';
        }

        if ($driver === 'sqlite') {
            foreach (DB::select('PRAGMA table_info(' . $this->quoteSqlite($table) . ')') as $columnInfo) {
                if ($columnInfo->name === $column) {
                    return (int) $columnInfo->notnull === 0;
                }
            }

            throw new RuntimeException("Column [{$table}.{$column}] does not exist.");
        }

        throw new RuntimeException("Schema recovery does not support database driver [{$driver}].");
    }

    private function indexNameExists(string $table, string $name): bool
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            return DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', DB::connection()->getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('INDEX_NAME', $name)
                ->exists();
        }

        if ($driver === 'sqlite') {
            foreach (DB::select('PRAGMA index_list(' . $this->quoteSqlite($table) . ')') as $index) {
                if ($index->name === $name) {
                    return true;
                }
            }

            return false;
        }

        throw new RuntimeException("Schema recovery does not support database driver [{$driver}].");
    }

    private function restoreUniqueIndexes(): void
    {
        foreach (self::UNIQUE_INDEXES as $index) {
            if ($this->hasIndexWithColumns($index['table'], $index['columns'], true)) {
                continue;
            }

            Schema::table($index['table'], function (Blueprint $table) use ($index) {
                $table->unique($index['columns'], $index['name']);
            });
        }
    }

    private function restoreForeignKeys(): void
    {
        foreach (self::FOREIGN_KEYS as $foreignKey) {
            if ($this->foreignKeyForColumn($foreignKey['table'], $foreignKey['column']) !== null) {
                continue;
            }

            Schema::table($foreignKey['table'], function (Blueprint $table) use ($foreignKey) {
                $constraint = $table->foreign($foreignKey['column'], $foreignKey['name'])
                    ->references($foreignKey['parent_column'])
                    ->on($foreignKey['parent']);

                if ($foreignKey['on_delete'] === 'CASCADE') {
                    $constraint->cascadeOnDelete();
                    return;
                }

                $constraint->restrictOnDelete();
            });
        }
    }

    private function hasIndexWithColumns(string $table, array $columns, bool $unique): bool
    {
        $driver = DB::getDriverName();
        $indexes = [];

        if ($driver === 'mysql') {
            $rows = DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', DB::connection()->getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->orderBy('INDEX_NAME')
                ->orderBy('SEQ_IN_INDEX')
                ->get(['INDEX_NAME', 'COLUMN_NAME', 'NON_UNIQUE']);

            foreach ($rows as $row) {
                $indexes[$row->INDEX_NAME]['unique'] = (int) $row->NON_UNIQUE === 0;
                $indexes[$row->INDEX_NAME]['columns'][] = $row->COLUMN_NAME;
            }
        } elseif ($driver === 'sqlite') {
            foreach (DB::select('PRAGMA index_list(' . $this->quoteSqlite($table) . ')') as $index) {
                $columnsInIndex = DB::select('PRAGMA index_info(' . $this->quoteSqlite($index->name) . ')');
                $indexes[$index->name] = [
                    'unique' => (int) $index->unique === 1,
                    'columns' => array_map(fn ($column) => $column->name, $columnsInIndex),
                ];
            }
        } else {
            throw new RuntimeException("Schema recovery does not support database driver [{$driver}].");
        }

        foreach ($indexes as $index) {
            if ($index['unique'] === $unique && $index['columns'] === $columns) {
                return true;
            }
        }

        return false;
    }

    private function quoteSqlite(string $identifier): string
    {
        return DB::connection()->getPdo()->quote($identifier);
    }
};
